<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DonorResponseController extends Controller
{
    public function handle(Request $request)
    {
        $user     = User::where('response_token', $request->query('token'))->firstOrFail();
        $response = $request->query('response');

        abort_if(! in_array($response, ['yes', 'no'], true), 400);

        DB::table('donor_responses')->updateOrInsert(
            ['user_id' => $user->id, 'blood_type' => $user->blood_type],
            ['response' => $response, 'updated_at' => now(), 'created_at' => now()]
        );


        $msg = $response === 'yes'
            ? __('word.thank_you_yes', [], 'en') . ' <br> '
            . __('word.thank_you_yes', [], 'ar') . ' <br> '
            . __('word.thank_you_yes', [], 'ku') . ' <br> '
            . __('word.thank_you_yes', [], 'ckb')
            : __('word.thank_you_no', [], 'en') . ' <br> '
            . __('word.thank_you_no', [], 'ar') . ' <br> '
            . __('word.thank_you_no', [], 'ku') . ' <br> '
            . __('word.thank_you_no', [], 'ckb');

        return response("<html><body style='font-family:sans-serif;text-align:center;padding:60px;'>
    <h2>" . ($response === 'yes' ? '✅' : '❌') . " {$msg}</h2>
    <p style='color:#666'>" . __('word.close_tab', [], 'en') . "</p><br>
    <p style='color:#666'>" . __('word.close_tab', [], 'ar') . "</p><br>
    <p style='color:#666'>" . __('word.close_tab', [], 'ku') . "</p><br>
    <p style='color:#666'>" . __('word.close_tab', [], 'ckb') . "</p><br>
</body></html>");
    }
}
