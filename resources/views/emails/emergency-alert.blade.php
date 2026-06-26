<!DOCTYPE html>
<html>
<body style="font-family:sans-serif;max-width:500px;margin:40px auto;padding:20px;">
    <h2 style="color:#dc2626;">🚨 Emergency @lang('word.blood_donation') Request</h2>
    <p>Hello <strong>{{ $notifiable->name }}</strong>,</p>
    <p>@lang('word.we_urgently_need') <strong>{{ $bloodType }}</strong> @lang('word.blood_right_now_can_you_come_to_donate_today')</p>

    <div style="margin:30px 0;display:flex;gap:12px;">
        <a href="{{ $yesUrl }}"
           style="background:#16a34a;color:#fff;padding:14px 28px;border-radius:8px;text-decoration:none;font-weight:700;font-size:1rem;">
            @lang('word.yes_i_can_come')
        </a>
        <a href="{{ $noUrl }}"
           style="background:#dc2626;color:#fff;padding:14px 28px;border-radius:8px;text-decoration:none;font-weight:700;font-size:1rem;">
            @lang('word.no_i_cannot_come')
        </a>
    </div>

    <p style="color:#666;font-size:0.85rem;">@lang('word.thank_you_for_being_a_lifesaver')</p>
</body>
</html>