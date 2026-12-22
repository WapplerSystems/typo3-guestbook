<?php
namespace WapplerSystems\WsGuestbook\Domain\Model;


use TYPO3\CMS\Extbase\DomainObject\AbstractEntity;

/**
 *
 */
class Entry extends AbstractEntity
{

    /**
     * Websites are only accepted and linked if they are absolute http(s) URLs
     */
    public const WEBSITE_PATTERN = '~^https?://[^\s/?#]+[^\s]*$~iD';

    /**
     * name
     *
     * @var string
     *
     */
    protected string $name = '';

    /**
     * city
     *
     * @var string
     */
    protected string $city = '';

    /**
     * email
     *
     * @var string
     *
     */
    protected string $email = '';

    /**
     * website
     *
     * @var string
     */
    protected string $website = '';

    /**
     * message
     *
     * @var string
     */
    protected string $message = '';

    /**
     * tstamp
     *
     * @var int
     */
    protected int $tstamp = 0;

    /**
     * hidden
     * @var bool
     */
    protected bool $hidden = true;

    /**
     * @return int $tstamp
     */
    public function getTstamp()
    {
        return $this->tstamp;
    }

    /**
     * Returns the name
     *
     * @return string $name
     */
    public function getName()
    {
        return $this->name;
    }

    /**
     * Sets the name
     *
     * @param string $name
     * @return void
     */
    public function setName($name)
    {
        $this->name = $name;
    }

    /**
     * Returns the city
     *
     * @return string $city
     */
    public function getCity()
    {
        return $this->city;
    }

    /**
     * Sets the city
     *
     * @param string $city
     * @return void
     */
    public function setCity($city)
    {
        $this->city = $city;
    }

    /**
     * Returns the email
     *
     * @return string $email
     */
    public function getEmail()
    {
        return $this->email;
    }

    /**
     * Sets the email
     *
     * @param string $email
     * @return void
     */
    public function setEmail($email)
    {
        $this->email = $email;
    }

    /**
     * Returns the website
     *
     * @return string $website
     */
    public function getWebsite()
    {
        return $this->website;
    }

    /**
     * Sets the website
     *
     * @param string $website
     * @return void
     */
    public function setWebsite($website)
    {
        $this->website = $website;
    }

    /**
     * Returns the message
     *
     * @return string $message
     */
    public function getMessage()
    {
        return $this->message;
    }

    /**
     * Sets the message
     *
     * @param string $message
     * @return void
     */
    public function setMessage($message)
    {
        $this->message = $message;
    }

    /**
     * @return bool $hidden
     */
    public function getHidden()
    {
        return $this->hidden;
    }

    /**
     * Sets the name
     *
     * @param bool $hidden
     * @return void
     */
    public function setHidden($hidden)
    {
        $this->hidden = $hidden;
    }

    /**
     * Key of the confirm/decline links in the moderation mail, emptied once the entry is confirmed
     */
    protected string $actionKey = '';

    public function getActionKey(): string
    {
        return $this->actionKey;
    }

    public function setActionKey(string $actionKey): void
    {
        $this->actionKey = $actionKey;
    }

    /**
     * Returns the website if it is an http(s) URL, otherwise an empty string
     */
    public function getWebsiteUrl(): string
    {
        $website = trim($this->website);
        return preg_match(self::WEBSITE_PATTERN, $website) === 1 ? $website : '';
    }
}
