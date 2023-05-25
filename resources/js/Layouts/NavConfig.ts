import {
  AcademicCapIcon,
  ArchiveBoxIcon,
  BookOpenIcon,
  CalculatorIcon,
  ChatBubbleLeftEllipsisIcon,
  CheckBadgeIcon,
  DocumentTextIcon,
  FolderIcon,
  HomeIcon,
  MagnifyingGlassIcon,
  NewspaperIcon,
  PaperAirplaneIcon,
  PencilIcon,
  PencilSquareIcon,
  UsersIcon,
  XCircleIcon,
} from '@heroicons/vue/24/outline';
import { InertiaLinkProps, Link } from '@inertiajs/vue3';
import { RouteName } from 'momentum-trail/dist/types/router';
import type { FunctionalComponent } from 'vue';
import { DefineComponent } from 'vue';

export type NavItemType = {
  id: string;
  href: RouteName | '#' | string;
  linkElement: DefineComponent<InertiaLinkProps> | 'a';
  label: string;
  children: NavItemType[];
  icon: FunctionalComponent | null;
};

function navConfig(tenant: string): NavItemType[] {
  return [
    { id: '0', href: 'inertia.home', linkElement: Link, label: 'Home', children: [], icon: HomeIcon },
    {
      id: '1',
      href: 'inertia.contacts',
      linkElement: Link,
      label: 'Contacts',
      children: [],
      icon: UsersIcon,
    },
    {
      id: '2',
      href: '#',
      linkElement: 'a',
      label: 'New',
      children: [
        {
          id: '2-0',
          href: `https://${tenant}.nodificloud.com/`,
          linkElement: 'a',
          label: 'Quote',
          children: [],
          icon: ChatBubbleLeftEllipsisIcon,
        },
        {
          id: '2-1',
          href: `https://${tenant}.nodificloud.com/`,
          linkElement: 'a',
          label: 'Application',
          children: [],
          icon: PencilSquareIcon,
        },
        {
          id: '2-2',
          href: `https://${tenant}.nodificloud.com/`,
          linkElement: 'a',
          label: 'Tick n Flick',
          children: [],
          icon: CheckBadgeIcon,
        },
        {
          id: '2-3',
          href: `https://${tenant}.nodificloud.com/`,
          linkElement: 'a',
          label: 'Scenario',
          children: [],
          icon: DocumentTextIcon,
        },
      ],
      icon: HomeIcon,
    },
    {
      id: '3',
      href: '#',
      linkElement: 'a',
      label: 'MyApps',
      children: [
        {
          id: '3-0',
          href: `https://${tenant}.nodificloud.com/`,
          linkElement: 'a',
          label: 'Scenarios',
          children: [],
          icon: DocumentTextIcon,
        },
        {
          id: '3-1',
          href: `https://${tenant}.nodificloud.com/`,
          linkElement: 'a',
          label: 'Quotes',
          children: [],
          icon: ChatBubbleLeftEllipsisIcon,
        },
        {
          id: '3-2',
          href: `https://${tenant}.nodificloud.com/`,
          linkElement: 'a',
          label: 'Drafts',
          children: [],
          icon: PencilIcon,
        },
        {
          id: '3-3',
          href: `https://${tenant}.nodificloud.com/`,
          linkElement: 'a',
          label: 'Submitted',
          children: [],
          icon: PaperAirplaneIcon,
        },
        {
          id: '3-4',
          href: `https://${tenant}.nodificloud.com/`,
          linkElement: 'a',
          label: 'Settled',
          children: [],
          icon: CheckBadgeIcon,
        },
        {
          id: '3-5',
          href: `https://${tenant}.nodificloud.com/`,
          linkElement: 'a',
          label: 'Lost',
          children: [],
          icon: XCircleIcon,
        },
        {
          id: '3-6',
          href: `https://${tenant}.nodificloud.com/`,
          linkElement: 'a',
          label: 'Archived',
          children: [],
          icon: ArchiveBoxIcon,
        },
      ],
      icon: FolderIcon,
    },
  ];
}

function toolConfig(tenant: Pick<App.Data.TenantData, 'name'>): NavItemType[] {
  return [
    {
      id: '5',
      href: `https://${tenant}.nodificloud.com/`,
      linkElement: 'a',
      label: "Glass's Guide",
      children: [],
      icon: NewspaperIcon,
    },
    {
      id: '6',
      href: `https://${tenant}.nodificloud.com/`,
      linkElement: 'a',
      label: 'ABN Lookup',
      children: [],
      icon: MagnifyingGlassIcon,
    },
    {
      id: '7',
      href: `https://${tenant}.nodificloud.com/`,
      linkElement: 'a',
      label: 'Nodifi Knowledge',
      children: [],
      icon: AcademicCapIcon,
    },
    {
      id: '8',
      href: `https://${tenant}.nodificloud.com/`,
      linkElement: 'a',
      label: 'Servicing Calculator',
      children: [],
      icon: CalculatorIcon,
    },
    {
      id: '9',
      href: `https://${tenant}.nodificloud.com/`,
      linkElement: 'a',
      label: 'SimplyKYC',
      children: [],
      icon: BookOpenIcon,
    },
  ];
}

const userDropdownConfig: Pick<NavItemType, 'id' | 'href' | 'label'>[] = [{ id: '8', href: 'logout', label: 'Logout' }];

export { navConfig, toolConfig, userDropdownConfig };
