<?php
namespace FinanceGPT\Laravel;
class FinanceGptApiException extends \RuntimeException
{
    public function __construct(string $message, public readonly int $status=0, public readonly ?string $apiCode=null, public readonly ?string $requestId=null, public readonly mixed $details=null){parent::__construct($message,$status);}
}
