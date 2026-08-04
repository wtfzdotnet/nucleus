import { defineConfig } from 'vitepress'
import { withMermaid } from 'vitepress-plugin-mermaid'

export default withMermaid(
  defineConfig({
    title: 'Nucleus',
    description: 'Extensible Multi-Tenant Configuration Engine for PHP 7.4+',
    themeConfig: {
      nav: [
        { text: 'Guide', link: '/guide/getting-started' },
        { text: 'Architecture', link: '/guide/architecture' },
        { text: 'Security & Cache', link: '/guide/encryption-and-caching' },
        { text: 'API Reference', link: '/reference/api' },
        { text: 'GitHub', link: 'https://github.com/wtfzdotnet/nucleus' }
      ],
      sidebar: [
        {
          text: 'Getting Started',
          items: [
            { text: 'Introduction & Quickstart', link: '/guide/getting-started' },
            { text: 'Core Architecture', link: '/guide/architecture' }
          ]
        },
        {
          text: 'Core Features & Standards',
          items: [
            { text: 'Encryption & Caching', link: '/guide/encryption-and-caching' },
            { text: 'Validation & Event Bus', link: '/guide/validation-and-events' },
            { text: 'Multi-Tenancy & Locking', link: '/guide/multi-tenancy-and-locking' },
            { text: 'Database & Persistence Adapters', link: '/guide/persistence-adapters' }
          ]
        },
        {
          text: 'Integration Scenarios',
          items: [
            { text: 'Magento-Style Webshop Hierarchy', link: '/guide/scenarios/magento-webshop' },
            { text: 'Multi-Tenant Enterprise SaaS', link: '/guide/scenarios/multi-tenant-saas' },
            { text: 'User Profiles & Preferences', link: '/guide/scenarios/user-profiles' }
          ]
        },
        {
          text: 'API Reference',
          items: [
            { text: 'Core Contracts & Interfaces', link: '/reference/api' }
          ]
        }
      ],
      socialLinks: [
        { icon: 'github', link: 'https://github.com/wtfzdotnet/nucleus' }
      ],
      footer: {
        message: 'Released under the MIT License.',
        copyright: 'Copyright © 2026 Michael Roterman & Nucleus Contributors'
      }
    }
  })
)
