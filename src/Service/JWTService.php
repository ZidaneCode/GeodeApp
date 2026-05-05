<?php
namespace App\Service;

use DateTimeImmutable;

class JWTService 
{
    /**
     * 
     * 
     * 
     * 
     * 
     */
    public function generate(array $header, array $payload , string $secrete,int $validity=10800 ): string
    {
        if($validity>0)
        {
            $now= new DateTimeImmutable();
            $exp=$now->getTimestamp()+$validity;

        $payload['iat']=$now->getTimestamp();
        $payload['exp']=$exp;
        }
        
        //on encode en base64
        $base64Header= base64_encode(json_encode($header));
        $base64Payloead= base64_encode(json_encode($payload));
        //on nettoie les valeur encodées 
        $base64Header=str_replace(['/','=','+'],['-','_',''],$base64Header);
        $base64Payloead=str_replace(['/','=','+'],['-','_',''],$base64Payloead);
        // on va générer la signature
        $secrete=base64_encode($secrete);

        $signature=hash_hmac('sha256',$base64Header.'.'.$base64Payloead,$secrete,true);
        $base64Signature=base64_encode($signature);
        $base64Signature=str_replace(['/','=','+'],['-','_',''],$base64Signature);

        $jwt=$base64Header.'.'.$base64Payloead.'.'.$base64Signature;


        return $jwt;
    }
    // on verife si le token est valide
    public function isValid(string $token):bool
    {
        return preg_match(
            '/^[a-zA-Z0-9\-\_\=]+\.[a-zA-Z0-9\-\_\=]+\.[a-zA-Z0-9\-\_\=]+$/',
            $token
            )===1;
    }

    //on récupere le payload
    public function getPayload(string $token): array
    {
        $array=explode('.',$token);
        //on decode le payload
        $payload=json_decode(base64_decode($array[1]),true);
        return $payload;

    }
    //on verife si le token a expiré 
    public function isExpired(string $token): bool
    {
        $payload= $this->getPayload($token);
        $now= new DateTimeImmutable();

        return $payload['exp']<$now->getTimestamp();
    }


    //on récupere le payload
    public function getHeader(string $token): array
    {
        $array=explode('.',$token);
        //on decode le header
        $header=json_decode(base64_decode($array[0]),true);
        return $header;

    }
    //on verife la signature 
    public function check(string $token,string $secret){

        $header=$this->getHeader($token);
        $payload=$this->getPayload($token);
        $verifToken=$this->generate($header,$payload,$secret,0);
        return $token===$verifToken;
    }


}