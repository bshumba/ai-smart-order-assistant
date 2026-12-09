# AI Smart Order Assistant

An AI-powered order processing application built with Laravel 13, MySQL and the Gemini API.

The application converts ordinary customer messages into structured orders, matches requested products against a real product catalogue, validates stock, generates quotations and automatically notifies the shop owner through queued emails.

---

## 1. Project Information

| Item | Description |
|---|---|
| Project Name | AI Smart Order Assistant |
| Framework | Laravel 13 |
| Language | PHP 8.3+ |
| Database | MySQL |
| Frontend | Blade + Tailwind CSS |
| AI Provider | Gemini API |
| AI Integration | Laravel HTTP Client |
| Testing | Pest |
| Email | Laravel Mail + Mailpit |
| Queue Driver | Database |
| Architecture | MVC + Service Layer + Events + Jobs |

### Project Objective

Build a small business application that demonstrates how traditional Laravel applications can integrate AI and automation to solve real-world business problems.

The application should understand customer requests without requiring customers to use predefined product forms.

**Core principle:**

AI interprets customer messages. Laravel handles business logic and makes business decisions.

---

## 2. Project Scope

### Version 1 – Core Features

1. Product management.
2. Customer message submission.
3. AI-powered order extraction.
4. Product matching against MySQL.
5. Stock availability validation.
6. Automatic quotation calculation.
7. Quotation storage and history.
8. Email notification using Laravel queues.

### Out of Scope

The following features are intentionally excluded from Version 1:

- User authentication and authorization.
- Customer registration.
- WhatsApp integration.
- Payment processing.
- Online checkout.
- Multiple shops or tenants.
- Complex inventory management.
- External workflow automation tools such as n8n.
- Redis and RabbitMQ.

These can be considered in future versions.

---

## 3. How the Application Works

### Step 1: Customer submits a message

Example:

"Hi, I need 5kg of beef and 3kg of chicken. How much will it cost?"

The shop owner enters the message into the application.

### Step 2: Laravel sends the message to Gemini

Laravel calls the Gemini generateContent API and requests JSON that matches the order schema.

The AI is instructed to identify:

- Product names.
- Requested quantities.
- Units of measurement.

The expected structured response:

```json
{
  "items": [
    {
      "product": "beef",
      "quantity": 5,
      "unit": "kg"
    },
    {
      "product": "chicken",
      "quantity": 3,
      "unit": "kg"
    }
  ]
}
```

The application requests structured JSON with a schema for products, quantities and units.

### Step 3: Laravel processes the extracted information

Laravel:

1. Validates the AI response.
2. Searches the products table.
3. Matches requested products.
4. Checks whether products are active.
5. Checks available stock.
6. Retrieves actual product prices.

AI is never responsible for determining prices or stock availability.

### Step 4: Laravel generates a quotation

Example product catalogue:

| Product | Price | Available stock |
|---|---:|---:|
| Beef | $6/kg | 50kg |
| Chicken | $4/kg | 30kg |

Generated quotation:

| Item | Calculation | Total |
|---|---|---:|
| Beef | 5 × $6 | $30 |
| Chicken | 3 × $4 | $12 |
| **Total** | | **$42** |

These are fictional sample prices.

### Step 5: Laravel saves the quotation

Laravel saves the quotation and its individual items in MySQL.

The operation will use a database transaction to ensure related records are saved consistently.

### Step 6: Laravel triggers automation

After the quotation transaction commits:

1. Laravel dispatches a QuotationCreated event.
2. A listener reacts to the event.
3. The listener dispatches an email notification job.
4. The job is placed in Laravel's database queue.
5. A queue worker processes the job.
6. The shop owner receives an email containing the quotation.

Mailpit will be used to inspect emails during development.

---

## 4. Database Design

Version 1 uses three main application tables.

### 4.1 products

Stores the products available for quotation.

| Column | Type | Description |
|---|---|---|
| id | BIGINT | Primary key |
| name | VARCHAR(255) | Product name |
| description | TEXT | Nullable description |
| price | DECIMAL(10,2) | Selling price |
| stock_quantity | DECIMAL(10,2) | Available quantity |
| unit | VARCHAR(30) | kg, piece, litre, etc. |
| is_active | BOOLEAN | Whether product can be quoted |
| created_at | TIMESTAMP | Creation date |
| updated_at | TIMESTAMP | Last update |

### 4.2 quotations

Stores generated quotations.

| Column | Type | Description |
|---|---|---|
| id | BIGINT | Primary key |
| reference | VARCHAR(50) | Unique quotation reference |
| customer_message | TEXT | Original customer message |
| status | VARCHAR(30) | Quotation status |
| currency | VARCHAR(3) | Currency code |
| subtotal | DECIMAL(10,2) | Calculated subtotal |
| total | DECIMAL(10,2) | Final total |
| created_at | TIMESTAMP | Creation date |
| updated_at | TIMESTAMP | Last update |

For Version 1, subtotal and total can be nullable when the quotation requires review and cannot yet be fully priced.

### 4.3 quotation_items

Stores the individual items belonging to a quotation.

| Column | Type | Description |
|---|---|---|
| id | BIGINT | Primary key |
| quotation_id | BIGINT | Foreign key |
| product_id | BIGINT | Nullable foreign key |
| product_name | VARCHAR(255) | Product name snapshot |
| quantity | DECIMAL(10,2) | Requested quantity |
| unit | VARCHAR(30) | Requested unit |
| unit_price | DECIMAL(10,2) | Price snapshot, nullable |
| line_total | DECIMAL(10,2) | Calculated line total, nullable |
| created_at | TIMESTAMP | Creation date |
| updated_at | TIMESTAMP | Last update |

### Important database decisions

**Why quotation_items instead of storing items as JSON?**

Although JSON would work for a quick prototype, a separate table gives us:

- Proper foreign key relationships.
- Easier querying.
- Better reporting possibilities.
- Easier validation.
- Better understanding of Eloquent relationships.

**Why save product_name and unit_price in quotation_items?**

A quotation must preserve historical information.

If a product's price changes from $6 to $7, previously generated quotations must continue displaying the original $6 price.

**Why is product_id nullable?**

AI may identify a product that does not exist in the product catalogue.

We should preserve the customer's original request instead of discarding it.

Unknown products will be flagged for manual review.

---

## 5. Eloquent Relationships

### Product Model

One product can appear in multiple quotation items.

```php
public function quotationItems(): HasMany
{
    return $this->hasMany(QuotationItem::class);
}
```

### Quotation Model

One quotation contains multiple quotation items.

```php
public function items(): HasMany
{
    return $this->hasMany(QuotationItem::class);
}
```

### QuotationItem Model

Each quotation item belongs to one quotation and can reference one product.

```php
public function quotation(): BelongsTo
{
    return $this->belongsTo(Quotation::class);
}

public function product(): BelongsTo
{
    return $this->belongsTo(Product::class);
}
```

These relationships will be implemented and explained during Phase 1.

---

## 6. Quotation Statuses

Use a PHP backed enum named `QuotationStatus`.

Initial statuses:

| Status | Meaning |
|---|---|
| draft | Quotation generated successfully |
| needs_review | One or more items require manual attention |

A quotation needs review when:

- A product cannot be matched.
- A product is inactive.
- Requested units do not match the catalogue.
- Requested quantity exceeds available stock.
- An item cannot be priced.

We will not automatically deduct stock when generating a quotation.

---

## 7. Business Rules

These rules must be enforced by Laravel.

1. AI must never determine actual product prices.
2. AI must never determine available stock.
3. AI responses must be validated before processing.
4. Only active products can be quoted.
5. Product units must match.
6. Quantities must be greater than zero.
7. Unknown products must be preserved and flagged for review.
8. Insufficient stock must be flagged for review.
9. Historical quotations must preserve original product names and prices.
10. Quotation totals must be calculated by Laravel.
11. Generating a quotation must not deduct stock.
12. Email notifications must only be dispatched after successful quotation creation.
13. API credentials must never be committed to Git.
14. Incomplete or refused AI responses must be handled safely.

For Version 1, no tax, discounts or shipping calculations are required.

Currency will be configurable rather than hardcoded into the quotation calculation logic.

---

## 8. Application Architecture

We will use a simple service-based architecture.

Controllers should handle HTTP requests and responses.

Services should contain application-specific business operations.

Events should announce important application occurrences.

Listeners should react to events.

Jobs should perform background work.

### Proposed folder structure

```text
app/
│
├── Enums/
│   └── QuotationStatus.php
│
├── Events/
│   └── QuotationCreated.php
│
├── Http/
│   ├── Controllers/
│   │   ├── ProductController.php
│   │   └── QuotationController.php
│   │
│   └── Requests/
│       ├── StoreProductRequest.php
│       ├── UpdateProductRequest.php
│       └── GenerateQuotationRequest.php
│
├── Jobs/
│   └── SendQuotationNotification.php
│
├── Listeners/
│   └── QueueQuotationNotification.php
│
├── Mail/
│   └── QuotationCreatedMail.php
│
├── Models/
│   ├── Product.php
│   ├── Quotation.php
│   └── QuotationItem.php
│
└── Services/
    ├── AI/
    │   └── OrderExtractionService.php
    │
    ├── OrderProcessingService.php
    └── QuotationService.php
```

We will only create classes when they are needed in their respective phases.

This avoids creating unnecessary abstractions before understanding why they are needed.

---

## 9. AI Integration

### Provider

Gemini API. OpenAI is planned as an optional alternative provider.

### API

Gemini generateContent API.

### Communication

Laravel HTTP Client.

### Configuration

Environment variables:

```env
GEMINI_API_KEY=
GEMINI_MODEL=

SHOP_OWNER_EMAIL=
QUOTATION_CURRENCY=USD
```

The model will be configurable so we can change it without modifying application business logic.

### OrderExtractionService

Responsible for:

- Preparing instructions for the AI model.
- Sending the customer message.
- Defining the expected JSON Schema.
- Handling API responses.
- Detecting refusals and incomplete responses.
- Returning structured extraction data.

The service must not:

- Search the products table.
- Calculate quotation totals.
- Update inventory.
- Save quotations.

Those responsibilities belong to Laravel application services.

### AI response validation

Even when using Structured Outputs, Laravel must validate the returned information.

We will handle:

- Missing products.
- Invalid quantities.
- Unexpected units.
- Empty item lists.
- API timeouts.
- Rate limits.
- Authentication failures.
- Refusals.
- Incomplete responses.

AI responses are external input, not trusted application data.

---

## 10. Events, Listeners and Jobs

### Event

`QuotationCreated`

Dispatched after a quotation has been successfully saved.

### Listener

`QueueQuotationNotification`

Reacts to QuotationCreated and dispatches the notification job.

### Job

`SendQuotationNotification`

Responsible for sending the email.

The job will implement Laravel's `ShouldQueue` contract.

### Queue configuration

Use:

```env
QUEUE_CONNECTION=database
```

The database queue will use Laravel's jobs and failed_jobs tables.

A queue worker will process pending jobs:

```bash
php artisan queue:work
```

We will learn how retries and failed jobs work.

We will not introduce Redis or RabbitMQ in Version 1.

---

## 11. Frontend Pages

The Blade and Tailwind CSS workspace includes an overview, AI-assisted entry, persisted quotation preview and history, printable quotation details, and product catalogue forms. The shared sidebar supports desktop collapse and a mobile drawer. Appearance follows the system by default and stores an explicit theme choice in the browser.

Use `npm install` to install frontend dependencies, `npm run dev` during development, or `npm run build` to create production assets. Build the assets before running view-rendering tests.

### Planned interfaces

The following Blade templates render without data as previews. Submission, provider configuration, review and filtering require future server-side integration.

| Template | Future view data and server responsibilities |
|---|---|
| `orders/manual.blade.php` | Optional `$products` with `id`, `name`, `unit`, `price` and `stock_quantity`, and optional `$currency`. Accept product IDs, decimal quantities and an optional customer message when submission is implemented. Resolve prices, units and stock on the server. |
| `quotations/review.blade.php` | Optional `$quotation`, `$products`, and `$issues`. Each issue has a `title` and `description`, optional `original` and `suggestion` strings, and a `correction` of `product`, `quantity` or `unit`. Supply server-validated corrections and revised totals when the workflow is implemented. |
| `products/aliases/index.blade.php` | Optional `$products` and `$aliases`. Each alias supplies `name`, canonical `product_name` and optional `language`. Provide authorised alias management and validation when routes are added. |
| `settings/ai.blade.php` | Provider and model options, redacted configuration status, explicit enablement, priority and extraction settings. Keep credential management on the server. |
| `ai/activity.blade.php` | Optional `$activities` with display-ready `date_time`, `method`, `provider`, `model`, `outcome`, `duration_ms`, `token_usage`, `fallback_reason` and `quotation_reference`. The status codes are `success`, `incomplete`, `quota`, `unavailable`, `invalid_response`, `rule_based` and `manual`. Send summaries without credentials or full customer messages. |
| `components/ai-failure.blade.php` | The AI entry page accepts a future `ai_failure` session value of `unavailable`, `rate_limit`, `timeout` or `invalid_response`. Generic notices can use `success`, `warning` or `error`. Manual ordering becomes available from this alert when an `orders.manual` route exists. |

Planned catalogue filters need product name, stock level and activation status queries. Planned quotation filters need reference, status, creation date and extraction method queries. The live lists continue to use the existing paginators.

### Product Pages

- Products index.
- Create product.
- Edit product.

### Quotation Pages

- Generate quotation.
- Quotation history.
- Quotation details.

### Main Workflow

The quotation generation page should contain:

1. A textarea for the customer message.
2. A button to generate the quotation.
3. An indication that AI is processing the message.
4. The extracted product information.
5. The generated quotation.
6. A warning when manual review is required.

No complex JavaScript framework is necessary.

---

## 12. Testing Strategy

Testing framework: Pest.

We will use a combination of feature tests and unit tests.

### Product tests

- Product can be created.
- Product can be updated.
- Product validation works.
- Inactive products cannot be quoted.

### AI integration tests

- Valid structured response is processed.
- Invalid response is rejected.
- API failures are handled.
- Refusals are handled.
- Missing information is handled.

AI API requests must be mocked during automated tests.

Tests should not require real API credentials or consume API credits.

### Quotation tests

- Products are matched correctly.
- Unknown products are flagged.
- Units are validated.
- Stock is checked.
- Totals are calculated correctly.
- Quotation items are saved.
- Historical prices are preserved.
- Transactions roll back when saving fails.

### Automation tests

- QuotationCreated event is dispatched.
- Listener dispatches the notification job.
- Notification job sends the correct email.
- Failed jobs can be inspected and retried.

---

## 13. Development Roadmap

Development will happen in six phases.

### Phase 1 – Laravel Foundation

Objectives:

- Create Laravel 13 application.
- Configure MySQL.
- Configure environment variables.
- Create migrations.
- Create Product model.
- Create Quotation model.
- Create QuotationItem model.
- Implement Eloquent relationships.
- Create sample product seeders.
- Understand database foreign keys.

Deliverable:

A working Laravel application connected to MySQL with the three main tables and sample data.

### Phase 2 – Product Management

Objectives:

- Create product routes.
- Create ProductController.
- Create Form Requests.
- Implement product creation.
- Implement product editing.
- Display product listings.
- Add validation.
- Write Pest tests.

Deliverable:

A working product management module.

### Phase 3 – AI Integration

Objectives:

- Configure Gemini API credentials.
- Understand HTTP requests.
- Implement OrderExtractionService.
- Use the Gemini generateContent API.
- Implement Structured Outputs.
- Define JSON Schema.
- Extract product names and quantities.
- Handle API errors.
- Validate extracted information.
- Write mocked integration tests.

Deliverable:

Laravel can convert ordinary customer messages into structured order information.

### Phase 4 – Order Processing and Quotations

Objectives:

- Implement product matching.
- Validate product units.
- Check stock availability.
- Handle unknown products.
- Implement quotation calculations.
- Implement QuotationService.
- Save quotations and quotation items.
- Use database transactions.
- Implement quotation statuses.
- Write Pest tests.

Deliverable:

A complete order-to-quotation workflow.

### Phase 5 – Events, Jobs and Queues

Objectives:

- Configure database queues.
- Set up Mailpit.
- Create quotation email template.
- Implement QuotationCreated event.
- Implement QueueQuotationNotification listener.
- Implement SendQuotationNotification job.
- Configure queue worker.
- Test successful email delivery.
- Understand failed jobs and retries.

Deliverable:

Automatically generated quotations trigger background email notifications.

### Phase 6 – Final Integration

Objectives:

- Implement quotation history.
- Implement quotation details.
- Improve interface.
- Add error handling.
- Test complete workflow.
- Improve README documentation.
- Perform final application testing.

Deliverable:

A complete, working AI Smart Order Assistant.

---

## 14. Development Environment

Required:

- PHP 8.3 or newer.
- Composer.
- Laravel 13.
- MySQL.
- Node.js and npm.
- Git.
- Code editor.
- Postman.
- Gemini API account and API key for live extraction.

Optional:

- Docker Desktop.
- Mailpit through Docker.

We will initially use locally installed MySQL if available. Docker can be introduced later.

---

## 15. Git and Project Management

Use Git from the beginning.

Suggested branch strategy:

```text
main
│
├── feature/project-foundation
├── feature/product-management
├── feature/openai-integration
├── feature/quotation-generation
├── feature/email-automation
└── feature/final-integration
```

Suggested commit messages:

```text
chore: initialize Laravel project

feat: add product migrations and models

feat: implement product management

feat: integrate OpenAI order extraction

feat: generate quotations from extracted orders

feat: implement quotation email notifications

test: add quotation workflow tests
```

---

## 16. Completion Criteria

Version 1 is complete when:

- [ ] Laravel 13 application runs successfully.
- [ ] MySQL connection works.
- [ ] Product management works.
- [ ] Eloquent relationships work correctly.
- [ ] Customer messages can be submitted.
- [ ] Gemini extracts structured order information.
- [ ] Laravel validates the extracted information.
- [ ] Products are matched against MySQL.
- [ ] Stock availability is checked.
- [ ] Quotations are calculated correctly.
- [ ] Quotations and items are saved.
- [ ] Unknown products are flagged.
- [ ] Quotation history works.
- [ ] QuotationCreated event works.
- [ ] Email notification job is queued.
- [ ] Queue worker processes the job.
- [ ] Mailpit receives the email.
- [ ] Pest tests pass.
- [ ] README contains setup instructions.

---

## 17. Learning Approach

This is a learning project, not a race to finish an application.

We will follow these rules:

1. Implement one phase at a time.
2. Understand the purpose of every important class.
3. Explain why we choose one implementation over another.
4. Understand Eloquent relationships rather than blindly copying code.
5. Use tests to verify important business operations.
6. Avoid unnecessary packages and abstractions.
7. Introduce advanced concepts only when the project requires them.
8. Do not move to the next phase until the current phase works.

Whenever we introduce something new, explain:

- What it is.
- Why we need it.
- How it works.
- What problem it solves.
- Whether there is a simpler alternative.

**The ultimate goal is not just to build an AI application. It is to understand how to integrate AI into a properly structured Laravel business application.**
