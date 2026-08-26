<?php
namespace FinanceGPT\Laravel\Http\Middleware;
use Closure;
use FinanceGPT\Laravel\FinanceGptWebhookVerifier;
use Illuminate\Http\Request;
class VerifyFinanceGptWebhook
{
    public function __construct(private FinanceGptWebhookVerifier $verifier){}
    public function handle(Request $request,Closure $next)
    {
        $secret=(string)config('financegpt.webhook_secret','');$timestamp=(string)$request->header('X-FinanceGPT-Timestamp','');$signature=(string)$request->header('X-FinanceGPT-Signature','');
        abort_unless($secret!==''&&$timestamp!==''&&$this->verifier->verify($secret,$timestamp,$request->getContent(),$signature),401,'Invalid FinanceGPT webhook signature.');
        return $next($request);
    }
}
