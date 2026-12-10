<?php declare(strict_types=1);

/**
 * object to contain cookie-data
 *
 * @author          David Lienhard <github@lienhard.win>
 * @copyright       David Lienhard
 */

namespace DavidLienhard\HttpClient;

/**
 * contains data of a cookie
 *
 * @author          David Lienhard <github@lienhard.win>
 * @copyright       David Lienhard
 */
class Cookie implements CookieInterface
{
    /**
     * saves cookie-data
     *
     * @author          David Lienhard <github@lienhard.win>
     * @copyright       David Lienhard
     * @param           string          $name       name of the cookie
     * @param           string          $value      value/payload of the cookie
     */
    public function __construct(
        private string $name,
        private string $value,
        private string|null $domain = null,
        private string $path = "/",
        private bool $secure = false,
        private bool $hostOnly = true
    )
    {
    }

    /**
     * returns the name of the cookie
     *
     * @author          David Lienhard <github@lienhard.win>
     * @copyright       David Lienhard
     */
    public function getName() : string
    {
        return $this->name;
    }

    /**
     * returns the value/payload of the cookie
     *
     * @author          David Lienhard <github@lienhard.win>
     * @copyright       David Lienhard
     */
    public function getValue() : string
    {
        return $this->value;
    }

    public function getDomain() : string|null
    {
        return $this->domain;
    }

    public function getPath() : string
    {
        return $this->path;
    }

    public function isSecure() : bool
    {
        return $this->secure;
    }

    public function isHostOnly() : bool
    {
        return $this->hostOnly;
    }
}
