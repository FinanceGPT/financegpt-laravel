<?php
namespace FinanceGPT\Laravel;
class FinanceGptWebhookVerifier
{
    public function verify(string $secret,string $timestamp,string $rawBody,string $signature): bool
    {
        $expected=hash_hmac('sha256',$timestamp.'.'.$rawBody,$secret);
        $signature=strtolower(trim($signature)); if(!str_starts_with($signature,'v1='))return false; return hash_equals($expected,substr($signature,3));
    }
}
