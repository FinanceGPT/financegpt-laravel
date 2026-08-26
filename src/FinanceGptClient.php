<?php
namespace FinanceGPT\Laravel;
use Illuminate\Http\Client\Factory;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Str;
class FinanceGptClient
{
    public function __construct(private Factory $http,private array $config){}
    public function get(string $path,array $query=[]): array{return $this->request('GET',$path,['query'=>$query]);}
    public function post(string $path,array $body=[],?string $idempotencyKey=null): array{return $this->request('POST',$path,['json'=>$body,'idempotency_key'=>$idempotencyKey]);}
    public function request(string $method,string $path,array $options=[]): array
    {
        $key=(string)($this->config['api_key']??''); if($key==='')throw new \RuntimeException('FINANCEGPT_API_KEY is required.');
        $max=max(0,(int)($this->config['max_retries']??2)); $attempt=0;
        do{
            $headers=['Accept'=>'application/json','Authorization'=>'Bearer '.$key,'X-FinanceGPT-SDK'=>'laravel/0.1.0'];
            if(!empty($options['idempotency_key']))$headers['Idempotency-Key']=(string)$options['idempotency_key'];
            $pending=$this->http->withHeaders($headers)->timeout((int)($this->config['timeout']??30));
            $url=rtrim((string)($this->config['base_url']??'https://financegpt.dev/api/v2'),'/').'/'.ltrim($path,'/');
            /** @var Response $response */
            $response=strtoupper($method)==='GET'?$pending->get($url,(array)($options['query']??[])):$pending->send(strtoupper($method),$url,['json'=>$options['json']??null]);
            if(in_array($response->status(),[429,502,503,504],true)&&$attempt<$max){$retry=(int)($response->header('Retry-After')?:0);usleep(($retry>0?min(30,$retry)*1000:500*(2**$attempt))*1000);$attempt++;continue;}
            $requestId=$response->header('X-FinanceGPT-Request-ID')?:null;
            $payload=$response->json(); if(!is_array($payload))$payload=['raw'=>$response->body()];
            if(!$response->successful())throw new FinanceGptApiException((string)($payload['message']??$payload['error']??'FinanceGPT API request failed.'),$response->status(),isset($payload['code'])?(string)$payload['code']:null,$requestId,$payload);
            return $payload;
        }while(true);
    }
}
