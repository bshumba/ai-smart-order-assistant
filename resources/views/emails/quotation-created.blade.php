<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quotation {{ $quotation->reference }}</title>
</head>
<body style="margin:0;padding:0;background-color:#f2f5f7;color:#14283b;font-family:Arial,sans-serif;">
    @php($needsReview = $quotation->status === \App\Enums\QuotationStatus::NeedsReview)
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background-color:#f2f5f7;">
        <tr>
            <td align="center" style="padding:20px 8px;">
                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:620px;background-color:#ffffff;border:1px solid #dbe4eb;">
                    <tr>
                        <td style="background-color:#102239;color:#ffffff;padding:18px 20px;font-size:15px;font-weight:bold;border-top:4px solid #0d766e;">AI Smart Order Assistant</td>
                    </tr>
                    <tr>
                        <td style="padding:20px;">
                            <h1 style="font-size:24px;line-height:1.2;margin:0 0 8px;">Quotation created</h1>
                            <p style="margin:0 0 6px;color:#46586b;font-size:14px;overflow-wrap:anywhere;">{{ $quotation->reference }}</p>
                            <p style="margin:0 0 20px;font-size:14px;font-weight:bold;color:{{ $needsReview ? '#85450e' : '#3c5268' }};">{{ $needsReview ? 'Needs Review' : 'Draft' }}</p>

                            @if ($needsReview)
                                <p style="padding:12px;margin:0 0 20px;background-color:#fff4db;border-left:3px solid #ae6b12;color:#75420d;font-size:14px;line-height:1.5;">
                                    This quotation requires manual review. Check the items before using the quotation.
                                </p>
                            @endif

                            <h2 style="font-size:16px;margin:0 0 8px;">Original customer message</h2>
                            <p style="background-color:#f2f5f7;padding:12px;margin:0 0 20px;font-size:14px;line-height:1.5;overflow-wrap:anywhere;">{!! nl2br(e($quotation->customer_message)) !!}</p>

                            <h2 style="font-size:16px;margin:0 0 8px;">Quotation items</h2>
                            <table width="100%" cellpadding="6" cellspacing="0" style="font-size:13px;line-height:1.4;border-collapse:collapse;">
                                <thead>
                                    <tr style="background-color:#edf3f6;color:#34495d;">
                                        <th scope="col" align="left">Product</th>
                                        <th scope="col" align="left">Qty / unit</th>
                                        <th scope="col" align="right">Unit price</th>
                                        <th scope="col" align="right">Line total</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($quotation->items as $item)
                                        <tr>
                                            <td style="border-bottom:1px solid #dbe4eb;overflow-wrap:anywhere;">{{ $item->product_name }}</td>
                                            <td style="border-bottom:1px solid #dbe4eb;overflow-wrap:anywhere;">{{ $item->quantity }} {{ $item->unit }}</td>
                                            <td align="right" style="border-bottom:1px solid #dbe4eb;">{{ $item->unit_price === null ? 'Unavailable' : $quotation->currency.' '.number_format((float) $item->unit_price, 2) }}</td>
                                            <td align="right" style="border-bottom:1px solid #dbe4eb;">{{ $item->line_total === null ? 'Unavailable' : $quotation->currency.' '.number_format((float) $item->line_total, 2) }}</td>
                                        </tr>
                                    @empty
                                        <tr><td colspan="4">No quotation items are available.</td></tr>
                                    @endforelse
                                </tbody>
                            </table>

                            <p style="padding:12px;margin:18px 0 0;background-color:#edf7f5;text-align:right;font-size:16px;font-weight:bold;color:#123e42;">
                                Total &nbsp; {{ $quotation->total === null ? 'Pending Review' : $quotation->currency.' '.number_format((float) $quotation->total, 2) }}
                            </p>
                        </td>
                    </tr>
                    <tr>
                        <td style="border-top:1px solid #dbe4eb;padding:12px 20px;font-size:12px;color:#46586b;">Automated quotation notification</td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
