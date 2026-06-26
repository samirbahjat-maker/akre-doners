<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>
        @lang('word.blood_donation', [], 'en') Request |<br>
        @lang('word.blood_donation', [], 'ar') طلب |<br>
        @lang('word.blood_donation', [], 'ku') داواکاریا خوێن<br>
        @lang('word.blood_donation', [], 'ckb') داواکاریا خوینێ<br>
    </title>

</head>

<body style="margin:0;padding:0;background:#f4f4f4;font-family:Arial;">

    <div
        style="max-width:650px;margin:40px auto;background:white;border-radius:20px;overflow:hidden;box-shadow:0 10px 40px rgba(0,0,0,.1);">

        <div style="background:linear-gradient(135deg,#b30024,#ff003c);padding:50px;text-align:center;color:white;">
            <h1 style="margin:0;font-size:20px;">🩸
                @lang('word.emergency_blood_request', [], 'en')<br>
                @lang('word.emergency_blood_request', [], 'ar')<br>
                @lang('word.emergency_blood_request', [], 'ku')<br>
                @lang('word.emergency_blood_request', [], 'ckb')<br></h1>
            <p style="margin-top:15px;font-size:18px;">
                @lang('word.urgent_need_for_blood', [], 'en') {{ $bloodType }} <br>
                <div dir="rtl" style="text-align:right;">
                    @lang('word.urgent_need_for_blood', [], 'ar') {{ $bloodType }}<br>
                    @lang('word.urgent_need_for_blood', [], 'ku') {{ $bloodType }}<br>
                @lang('word.urgent_need_for_blood', [], 'ckb'){{ $bloodType }} <br>
            </div>
            </p>
        </div>

        <div style="padding:40px;">

            <h2>Hello {{ $notifiable->name }},</h2>

            <p style="font-size:15px;line-height:1.8;color:#555;">
                @lang('word.urgent_blood_request_text', [], 'en')<br>
            <div dir="rtl" style="text-align:right;">
                @lang('word.urgent_blood_request_text', [], 'ar') <br>
                @lang('word.urgent_blood_request_text', [], 'ku') <br>
                @lang('word.urgent_blood_request_text', [], 'ckb') <br>
            </div>
            </p>

            <div style="background:#fff5f5;padding:25px;border-radius:16px;margin:30px 0;">
                <h4 style="margin-top:0;color:#b30024;">
                    {{-- English (LTR) --}}
                    @lang('word.required_blood_type', [], 'en') : {{ $bloodType }}<br>

                    {{-- Arabic (RTL) --}}
                    <div dir="rtl" style="text-align:right;">
                        @lang('word.required_blood_type', [], 'ar') : {{ $bloodType }}
                    </div>

                    {{-- Kurdish (Badînî, RTL) --}}
                    <div dir="rtl" style="text-align:right;">
                        @lang('word.required_blood_type', [], 'ku') : {{ $bloodType }}
                    </div>

                    {{-- Central Kurdish (Sorani, RTL) --}}
                    <div dir="rtl" style="text-align:right;">
                        @lang('word.required_blood_type', [], 'ckb') : {{ $bloodType }}
                    </div>
                </h4>

                <p style="color:#666;">
                    @lang('word.your_donation_may_help', [], 'en')<br>
                <div dir="rtl" style="text-align:right;">
                    @lang('word.your_donation_may_help', [], 'ar')<br>
                    @lang('word.your_donation_may_help', [], 'ku')<br>
                    @lang('word.your_donation_may_help', [], 'ckb')<br>
                </div>
                </p>
            </div>

            <div style="text-align:center;margin-top:40px;">

                <a href="{{ $yesUrl }}"
                    style="display:inline-block;padding:16px 32px;background:#16a34a;color:white;text-decoration:none;border-radius:14px;font-weight:bold;margin-right:10px;">
                    @lang('word.yes_i_can_come_title', [], 'en')<br>
                    <div dir="rtl" style="text-align:right;">
                        @lang('word.yes_i_can_come_title', [], 'ar')<br>
                        @lang('word.yes_i_can_come_title', [], 'ku')<br>
                        @lang('word.yes_i_can_come_title', [], 'ckb')<br>
                    </div>

                </a>

                <a href="{{ $noUrl }}"
                    style="display:inline-block;padding:16px 32px;background:#dc2626;color:white;text-decoration:none;border-radius:14px;font-weight:bold;">
                    @lang('word.i_can_t_come', [], 'en')<br>
                    <div dir="rtl" style="text-align:right;">

                        @lang('word.i_can_t_come', [], 'ar')<br>
                        @lang('word.i_can_t_come', [], 'ku')<br>
                        @lang('word.i_can_t_come', [], 'ckb')<br>
                    </div>
                </a>

            </div>

            <div style="margin-top:50px;color:#777;font-size:15px;">
                @lang('word.thank_you_for_helping_save_lives', [], 'en')<br>
                <div dir="rtl" style="text-align:right;">
                    @lang('word.thank_you_for_helping_save_lives', [], 'ar')<br>
                    @lang('word.thank_you_for_helping_save_lives', [], 'ku')<br>
                    @lang('word.thank_you_for_helping_save_lives', [], 'ckb')<br>
                </div>

            </div>

        </div>

    </div>

</body>

</html>
