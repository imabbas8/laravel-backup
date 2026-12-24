<?php

namespace Spatie\Backup\Enums;

use RuntimeException;
use ZipArchive;

enum Encryption: string
{
    case None = 'none';
    case Default = 'default';
    case Aes128 = 'aes128';
    case Aes192 = 'aes192';
    case Aes256 = 'aes256';

    public function algorithm(): ?int
    {
        return match ($this) {
            self::None => null,
            self::Default, self::Aes256 => defined(ZipArchive::class.'::EM_AES_256')
                ? ZipArchive::EM_AES_256
                : null,
            self::Aes128 => defined(ZipArchive::class.'::EM_AES_128')
                ? ZipArchive::EM_AES_128
                : null,
            self::Aes192 => defined(ZipArchive::class.'::EM_AES_192')
                ? ZipArchive::EM_AES_192
                : null,
        };
    }

    public function algorithmOrFail(): int
    {
        $algorithm = $this->algorithm();

        if ($algorithm === null) {
            throw new RuntimeException("The configured backup encryption algorithm '{$this->value}' is not available on this system, so the backup would not be encrypted.");
        }

        return $algorithm;
    }

    public function shouldEncrypt(): bool
    {
        return $this->algorithm() !== null;
    }
}
