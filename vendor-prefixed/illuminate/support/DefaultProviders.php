<?php

namespace CbxTaxonomyScoped\Illuminate\Support;

class DefaultProviders
{
    /**
     * The current providers.
     *
     * @var array
     */
    protected $providers;
    /**
     * Create a new default provider collection.
     *
     * @return void
     */
    public function __construct(?array $providers = null)
    {
        $this->providers = $providers ?: [\CbxTaxonomyScoped\Illuminate\Auth\AuthServiceProvider::class, \CbxTaxonomyScoped\Illuminate\Broadcasting\BroadcastServiceProvider::class, \CbxTaxonomyScoped\Illuminate\Bus\BusServiceProvider::class, \CbxTaxonomyScoped\Illuminate\Cache\CacheServiceProvider::class, \CbxTaxonomyScoped\Illuminate\Foundation\Providers\ConsoleSupportServiceProvider::class, \CbxTaxonomyScoped\Illuminate\Concurrency\ConcurrencyServiceProvider::class, \CbxTaxonomyScoped\Illuminate\Cookie\CookieServiceProvider::class, \CbxTaxonomyScoped\Illuminate\Database\DatabaseServiceProvider::class, \CbxTaxonomyScoped\Illuminate\Encryption\EncryptionServiceProvider::class, \CbxTaxonomyScoped\Illuminate\Filesystem\FilesystemServiceProvider::class, \CbxTaxonomyScoped\Illuminate\Foundation\Providers\FoundationServiceProvider::class, \CbxTaxonomyScoped\Illuminate\Hashing\HashServiceProvider::class, \CbxTaxonomyScoped\Illuminate\Mail\MailServiceProvider::class, \CbxTaxonomyScoped\Illuminate\Notifications\NotificationServiceProvider::class, \CbxTaxonomyScoped\Illuminate\Pagination\PaginationServiceProvider::class, \CbxTaxonomyScoped\Illuminate\Auth\Passwords\PasswordResetServiceProvider::class, \CbxTaxonomyScoped\Illuminate\Pipeline\PipelineServiceProvider::class, \CbxTaxonomyScoped\Illuminate\Queue\QueueServiceProvider::class, \CbxTaxonomyScoped\Illuminate\Redis\RedisServiceProvider::class, \CbxTaxonomyScoped\Illuminate\Session\SessionServiceProvider::class, \CbxTaxonomyScoped\Illuminate\Translation\TranslationServiceProvider::class, \CbxTaxonomyScoped\Illuminate\Validation\ValidationServiceProvider::class, \CbxTaxonomyScoped\Illuminate\View\ViewServiceProvider::class];
    }
    /**
     * Merge the given providers into the provider collection.
     *
     * @param  array  $providers
     * @return static
     */
    public function merge(array $providers)
    {
        $this->providers = array_merge($this->providers, $providers);
        return new static($this->providers);
    }
    /**
     * Replace the given providers with other providers.
     *
     * @param  array  $replacements
     * @return static
     */
    public function replace(array $replacements)
    {
        $current = new Collection($this->providers);
        foreach ($replacements as $from => $to) {
            $key = $current->search($from);
            $current = is_int($key) ? $current->replace([$key => $to]) : $current;
        }
        return new static($current->values()->toArray());
    }
    /**
     * Disable the given providers.
     *
     * @param  array  $providers
     * @return static
     */
    public function except(array $providers)
    {
        return new static((new Collection($this->providers))->reject(fn($p) => in_array($p, $providers))->values()->toArray());
    }
    /**
     * Convert the provider collection to an array.
     *
     * @return array
     */
    public function toArray()
    {
        return $this->providers;
    }
}
