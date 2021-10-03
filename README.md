# Nucleus

Nucleus is a library designed to maintain different varieties of configuration within a PHP application.

As such you can maintain different kinds of configuration from different sources, 
and get the right settings based on provided context and resolvers.

Whether you want to simply keep a single database table, or multiple levels of configuration spread across different sources,
for example redis, postgresql, it's really up to you!

The idea is heavy influenced by having worked on plentiful of Magento projects, but always felt the lack of such a generic 
great tool to accustom an application towards configuration, either it being a certain language presentation of a website,
features to toggle on or off during migrations, or subscription based features.

This library is still young and albeit we strive to be supporting as many use cases as possible, sometimes the glove 
simply does not fit. We would love to encourage you to contribute to the library to keep taking us to the next level 
as a community.

## A general thanks

- To Magento, for inspiring this idea in a broader context.
    - When it comes to customization and configuring a storefront, Magento has done a great job, the intention of this library
      is to follow up on that idea and take it way wider than it ever could within the scope of a platform as theirs.


## The general idea

If you came to this library, let's be honest, we've all thought about this problem at some stage.

You want to persist settings in the first use-case, then you might actually want to deviate in certain circumstances,
and you end up in a place where there are no generic solutions for that problem. It's all that hard in a single problem 
space, but if you could use something cooked up already, it saves everyone a bunch of time :-).

To give you an idea of several simple use cases we support; 

- You could have general flat system settings managed in MySQL, but actually being read from something in memory like Redis.
- You could have those flat system settings, but alter some based on a feature flag.
    - Change the default checkout method of a merchant's website if the platform is marked as down in Redis through a feature flag?
        - Weight based priority resolving, through registered event listeners. 
    - Dynamically change the payment methods you'd display based on which a country generally supports.
    - Change api providers for certain data that might be country specific
- You could even really add layered configuration that propagates
    - Like Magento; `system` -> `store` -> `view` scoping
    - Invent your own; `system` -> `website` scoping
- Conflicting settings;
    - Inform the end-user through prepared DTO view objects where the information is easy to extract from
    - Dynamically change settings based on conflicts
       - Weight averaged fallbacks 
- We try very hard to make it possible to do whatever you like, if your certain use case doesn't work we always welcome you to 
  help us to build a feature complete system for anyone to use, just submit a [pull request](CONTRIBUTING.md)

## Challenges

- Making sure ahead of time we get most of the required settings in 1 go instead of going back and forth.
    - By adding as much context to each request early, we can easily obtain most required settings on the get go.
    - By adding simple caching we can alleviate the strain this might cause on databases.
        - Could possibly really build smart caching and layering up settings through cache.
- Creating a basic scoping system shouldn't be a big effort; however making sure it would align with future additions might be a pain.
    - In that sense, even the scoping system should be something that is added "dynamically" on top of this library, to not limit it to this idea.

## Definitions of scope

- A setting will dictate which resolvers it is compatible with, and the resolvers in turn will allow context to be digested.
    - A setting needs
        - Data providing; filling choices in a dropdown, but also allow multiple or singular values.
        - Resolvers to be queried in priority
            - Should be able to fall back on previous resolvers if a value is really not accepted at a lower scope level.
        - Values like parent scopes and their values should be accessible for an end-user to implement interfaces with.
- Resolvers will contain logic for making or abstaining from decisions, based on given context.
- Decision-making should be easily modified to custom behavior.
- Scope based resolving of settings is not the `end-game`, allow any implementation.
- Feature flags are present to instantly disable settings that impact production sites.
- Feature flags are present to also be used by resolvers to ascertain if a function is paid for, albeit enabled in a given context.
- Given stated above the return object of a setting should at least contain;
    - The resolved value
    - The resolver that resolved the value
    - Previous resolver that didn't resolve the value
    - The parent if the setting is actually scoped
    - The feature flags and their values if present for a setting
    - The feature flags that influenced the decision
    - An easy way to store these decisions for audits

### Context

A setting in simple terms is just a reference to a certain identifier of that setting.

When trying to resolve a setting on a certain level, and what's it value should be we provide context.

Context could be for instance;

- A user's browser language
- An administrative user
- A specific scope we want a value for ( system / website / view )
- A merchant's store id that we are using for a customer, which resolves to a certain scope or below
- Actionable context
    - A user paid in EUR
    - A user has a certain subscription type, so in whatever case some settings should not be visible or allowed.

Given we request the value of a setting with multiple contexts we are basically telling the Configuration engine
that we'd like to obtain all possible and related settings from storage for those contexts. As such
the View DTO object should contain all this information to make it possible for end-users to create beautiful interfaces
that can digest this information. 

For example imagine we'd have a `BrowserLanguageContext` and a `MerchantStoreContext`.

The following settings exist;

| setting                 | scope    | scope_identifier | value |
|-------------------------|----------|------------------|-------|
| system.default_language | system   | NULL             | EN    |
| system.default_language | merchant | 1                | NL    |

The following resolvers are registered for this setting ( ordered by priority );

- DefaultResolver('system')

Now we'd like to retrieve the setting `system.default_language`, with a context of `new BrowserLanguageContext('NL')`. 

- Given we have no match with `NL`, for a default it fails
- Given we have the `DefaultResolver` set to system, it will resolve to `EN`.


Now let's change that up, we'd like to retrieve the setting `system.default_language`, but with more resolvers.

- MerchantStoreResolver(1)
- DefaultResolver('system')

Just adding that resolver won't change a thing, unless we actually try to retrieve the setting with the correct context for 
`system.default_language`, so we will give it context of `new BrowserLanguageContext('NL')`, but also actually add the merchant store's context we are on
by adding the `MerchantStoreContext(1)`.

- Given we have a context for the `MerchantStoreResolver` it will try and match with `NL`, because the `MerchantContext` will resolve the value.
    - Given this resolver depends on the context of the `BrowserLanguageContext`, it would only allow the value to be 
      determined if the appropriate context is available.
- The `DefaultResolver` should never be called at this point, the value has been already resolved.



    // Feature flag
    public const BITMASK_IS_FEATURE_FLAG = 0;

    // Setting flag
    public const BITMASK_IS_SETTING = 1;

    // Is this a global system setting that should be used as a base?
    public const BITMASK_IS_SYSTEM_SETTING = 2;

    // Is this a default setting that (possibly) already overrides a system default?
    public const BITMASK_IS_DEFAULT_SETTING = 4;

    // Is this setting locked to a particular set of scopes?
    public const BITMASK_IS_SCOPE_LOCKED = 8;

    // Is this setting subject to a specific entity for given context?
    public const BITMASK_HAS_SCOPE_IDENTIFIER = 16;

    // Does this setting support parents?
    public const BITMASK_HAS_PARENTS = 32;

    // Does this setting depend on other settings or feature flags?
    public const BITMASK_HAS_DEPENDENCIES = 64;

    public const BITMASK_TYPE_BOOLEAN = 512;
    public const BITMASK_TYPE_INT = 1024;
    public const BITMASK_TYPE_FLOAT = 2048;
    public const BITMASK_TYPE_STRING = 4096;
    public const BITMASK_TYPE_OBJECT = 8192;
    public const BITMASK_TYPE_JSON = 16384;
