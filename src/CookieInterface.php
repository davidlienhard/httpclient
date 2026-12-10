<?php declare(strict_types=1);

/**
 * interface for the cookie object
 *
 * @author          David Lienhard <github@lienhard.win>
 * @copyright       David Lienhard
 */

namespace DavidLienhard\HttpClient;

/**
 * interface for the cookie object
 *
 * @author          David Lienhard <github@lienhard.win>
 * @copyright       David Lienhard
 */
interface CookieInterface
{
    /**
     * saves cookie-data
     *
     * @author          David Lienhard <github@lienhard.win>
     * @copyright       David Lienhard
     * @param           string          $name       name of the cookie
     * @param           string          $value      value/payload of the cookie
     */
    public function __construct(string $name, string $value);

    /**
     * returns the name of the cookie
     *
     * @author          David Lienhard <github@lienhard.win>
     * @copyright       David Lienhard
     */
    public function getName() : string;

    /**
     * returns the value/payload of the cookie
     *
     * @author          David Lienhard <github@lienhard.win>
     * @copyright       David Lienhard
     */
    public function getValue() : string;

    /**
     * returns the cookie domain, if one was received from a Set-Cookie header
     */
    public function getDomain() : string|null;

    /**
     * returns the cookie path
     */
    public function getPath() : string;

    /**
     * whether the cookie is restricted to secure requests
     */
    public function isSecure() : bool;

    /**
     * whether the cookie is host-only
     */
    public function isHostOnly() : bool;
}
