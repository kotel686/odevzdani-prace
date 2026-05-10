<?php

namespace App\Http\Controllers\Profile;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Response;
use Lunar\Models\Order;

/**
 * Controller responsible for profile order actions.
 */
class OrderController extends Controller
{
    /**
     * Generate and download the PDF invoice for a specific order.
     *
     * @param  Order  $order  The target order.
     * @return Response
     */
    public function downloadInvoice(Order $order)
    {

        $order->load([
            'lines.purchasable',
            'billingAddress',
            'shippingAddress',
            'currency',
        ]);

        $pdf = Pdf::loadView('pdf.invoice', [
            'order' => $order,
            'settings' => SiteSetting::instance(),
        ]);

        return $pdf->download('invoice-'.$order->reference.'.pdf');
    }
}
