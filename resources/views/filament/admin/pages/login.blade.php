<x-filament-panels::page.simple>
    <style>
        .fi-simple-layout,.fi-simple-main-ctn,.fi-simple-main,.fi-simple-page{background:#fff!important}.fi-simple-main-ctn{width:100%!important}.fi-simple-main{max-width:100%!important;width:100%!important;padding:0!important}.fi-simple-page-content{max-width:none!important;width:100%!important;padding:0!important}.fi-simple-header{display:none!important}
        html,body{overflow:hidden!important;height:100%;background:#fff}.fi-simple-layout{height:100dvh;overflow:hidden}.helpdesk-login{height:100dvh;min-height:0;display:flex;align-items:center;justify-content:center;background:#fff;padding:16px;transform:translateY(-48px)}.helpdesk-login__form{width:min(470px,100%)}.helpdesk-login__card{width:100%;background:#fff;border:1px solid #d8dee6;border-radius:12px;padding:38px;box-shadow:0 8px 24px rgba(16,24,40,.07)}
        .helpdesk-login__brand{text-align:center;margin-bottom:28px}.helpdesk-login__brand strong{display:block;color:#0d6b49;font-size:21px;letter-spacing:-.4px}.helpdesk-login__brand span{display:block;margin-top:5px;color:#667085;font-size:11px}.helpdesk-login__card h2{margin:0 0 6px;color:#101828;font-size:23px;text-align:center;font-weight:750}.helpdesk-login__card>p{margin:0 0 20px;color:#667085;text-align:center;font-size:12px}.helpdesk-login__footer{text-align:center;margin-top:18px;color:#98a2b3;font-size:11px}@media(max-width:600px){html,body{overflow:hidden!important}.helpdesk-login{padding:12px 16px}.helpdesk-login__form{width:min(400px,100%)}.helpdesk-login__brand{margin-bottom:26px}.helpdesk-login__card{padding:32px}}
    </style>
    <div class="helpdesk-login"><section class="helpdesk-login__form"><div class="helpdesk-login__card">
        <div class="helpdesk-login__brand"><strong>HELPDESK IT</strong><span>Solusi cepat kendala IT Anda</span></div>
        <h2>Selamat datang</h2><p>Masuk ke panel admin untuk mengelola laporan kendala IT.</p>
        {{ $this->content }}
        <div class="helpdesk-login__footer">© {{ date('Y') }} Helpdesk IT Support</div>
    </div></section></div>
</x-filament-panels::page.simple>
