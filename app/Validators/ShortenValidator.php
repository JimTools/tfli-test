<?php

declare(strict_types=1);

namespace App\Validators;

use App\ValueObject\Link;
use App\ValueObject\ObjectInterface;
use DateTimeImmutable;
use function App\dd;

class ShortenValidator extends Validator
{
    protected function rules(): array
    {
        return [
            'url' =>  static function(?string $url) {

                if($url === null) {
                    return new Invalid('url', null, 'URL is required.');
                }

                if(filter_var($url, FILTER_VALIDATE_URL) === false) {
                    return new Invalid('url', $url, 'Invalid URL.');
                }

                return null;
            },
            'expires' =>  static function(?string $expires) {
                if($expires === null) {
                    return null;
                }

                $date = DateTimeImmutable::createFromFormat(DateTimeImmutable::ATOM, $expires);
                if ($date === false) {
                    return new Invalid('expires', $expires, 'Invalid expiry date.');
                }

                $now = new DateTimeImmutable();
                if($date < $now) {
                    return new Invalid('expires', $expires, 'expiry cannot be in the past.');
                }

            }
        ];
    }

    /**
     * @param array $data
     * @return ObjectInterface<Link>
     *
     * @throws \Exception
     */
    public function toObject(array $data): ObjectInterface
    {
        if (!$this->validated) {
            throw new \RuntimeException('validation must be run first.');
        }

        if (!empty($this->errors)) {
            throw new \RuntimeException('cannot create object in invalid state');
        }

        $expiry = null;
        if($data['expires'] !== null) {
            $expiry = new DateTimeImmutable($data['expires']);
        }

        return new Link(null, $data['url'], null, $expiry);
    }
}
