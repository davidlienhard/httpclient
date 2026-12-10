<?php declare(strict_types=1);

/**
 * object to contain multiple cookies
 *
 * @author          David Lienhard <github@lienhard.win>
 * @copyright       David Lienhard
 */

namespace DavidLienhard\HttpClient;

/**
 * object to contain multiple cookies
 *
 * @author          David Lienhard <github@lienhard.win>
 * @copyright       David Lienhard
 */
class CookieJar implements CookieJarInterface
{
    /**
     * list of all cookies in this jar
     * @var     array<CookieInterface>
     */
    private array $cookies = [];

    /**
     * saves cookies into this jar
     *
     * @author          David Lienhard <github@lienhard.win>
     * @copyright       David Lienhard
     * @param           CookieInterface $cookies    list of cookies to add
     */
    public function __construct(CookieInterface ...$cookies)
    {
        $this->cookies = $cookies;
    }

    /**
     * adds new cookies to this jar
     *
     * @author          David Lienhard <github@lienhard.win>
     * @copyright       David Lienhard
     * @param           CookieInterface $cookies    list of cookies to add
     */
    public function addCookie(CookieInterface ...$cookies) : void
    {
        $this->cookies = array_merge($this->cookies, $cookies);
    }

    /**
     * returns all cookies in this jar
     *
     * @author          David Lienhard <github@lienhard.win>
     * @copyright       David Lienhard
     */
    public function getCookies() : array
    {
        return $this->cookies;
    }

    /**
     * returns the number of cookies in this jar
     *
     * @author          David Lienhard <github@lienhard.win>
     * @copyright       David Lienhard
     */
    public function getCount() : int
    {
        return count($this->cookies);
    }

    /**
     * returns all cookies as a string
     *
     * @author          David Lienhard <github@lienhard.win>
     * @copyright       David Lienhard
     */
    public function getAsString(string $url = "") : string
    {
        $cookieArray = [];
        $host = "";
        $scheme = "";
        $path = "/";

        if ($url !== "") {
            $host = \strtolower(\strval(\parse_url($url, PHP_URL_HOST)));
            $scheme = \strtolower(\strval(\parse_url($url, PHP_URL_SCHEME)));
            $path = \strval(\parse_url($url, PHP_URL_PATH) ?: "/");
        }

        foreach ($this->cookies as $cookie) {
            $domain = $cookie->getDomain();
            $cookiePath = $cookie->getPath();

            if ($url !== "" && $domain !== null) {
                $domain = \strtolower(\ltrim($domain, "."));
                $hostMatches = $cookie->isHostOnly()
                    ? $host === $domain
                    : $host === $domain || \str_ends_with($host, ".".$domain);

                $pathMatches = $path === $cookiePath
                    || \str_starts_with($path, $cookiePath === "/" ? "/" : rtrim($cookiePath, "/")."/");

                if (!$hostMatches || !$pathMatches) {
                    continue;
                }

                if ($cookie->isSecure() && $scheme !== "https") {
                    continue;
                }
            }

            $cookieArray[] = $cookie->getName()."=".$cookie->getValue().";";
        }

        $cookieString = implode("", $cookieArray);

        return $cookieString;
    }
}
