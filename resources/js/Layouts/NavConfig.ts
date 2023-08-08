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
import type { InertiaLinkProps } from '@inertiajs/vue3';
import { Link } from '@inertiajs/vue3';
import { route } from 'momentum-trail';
import type { RouteName } from 'momentum-trail/dist/types/router';
import type { DefineComponent, FunctionalComponent } from 'vue';

export type NavItemType = {
  id: string;
  href: RouteName | '#' | string;
  linkElement: DefineComponent<InertiaLinkProps> | 'a';
  label: string;
  children: NavItemType[];
  icon: FunctionalComponent | null;
};

function navConfig(cloudUrl: string): NavItemType[] {
  return [
    { id: '0', href: route('inertia.home'), linkElement: Link, label: 'Home', children: [], icon: HomeIcon },
    {
      id: '1',
      href: route('inertia.contacts'),
      linkElement: 'a',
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
          href: `${cloudUrl}/nodifi/quote`,
          linkElement: 'a',
          label: 'Quote',
          children: [],
          icon: ChatBubbleLeftEllipsisIcon,
        },
        {
          id: '2-1',
          href: `${cloudUrl}/nodifi/startapp`,
          linkElement: 'a',
          label: 'Application',
          children: [],
          icon: PencilSquareIcon,
        },
        {
          id: '2-2',
          href: route('inertia.tickflick.index'),
          linkElement: Link,
          label: 'Tick n Flick',
          children: [],
          icon: CheckBadgeIcon,
        },
        {
          id: '2-3',
          href: `${cloudUrl}/nodifi/scenario`,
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
          href: route('inertia.scenarios.index'),
          linkElement: Link,
          label: 'Scenarios',
          children: [],
          icon: DocumentTextIcon,
        },
        {
          id: '3-1',
          href: route('inertia.quotes.index'),
          linkElement: Link,
          label: 'Quotes',
          children: [],
          icon: ChatBubbleLeftEllipsisIcon,
        },
        {
          id: '3-2',
          href: route('inertia.applications.drafts'),
          linkElement: Link,
          label: 'Drafts',
          children: [],
          icon: PencilIcon,
        },
        {
          id: '3-3',
          href: route('inertia.applications.submissions'),
          linkElement: Link,
          label: 'Submissions',
          children: [],
          icon: PaperAirplaneIcon,
        },
        {
          id: '3-4',
          href: route('inertia.applications.settled'),
          linkElement: Link,
          label: 'Settled',
          children: [],
          icon: CheckBadgeIcon,
        },
        {
          id: '3-5',
          href: route('inertia.applications.lost'),
          linkElement: Link,
          label: 'Lost',
          children: [],
          icon: XCircleIcon,
        },
        {
          id: '3-6',
          href: route('inertia.applications.archived'),
          linkElement: Link,
          label: 'Archived',
          children: [],
          icon: ArchiveBoxIcon,
        },
      ],
      icon: FolderIcon,
    },
  ];
}

function toolConfig(cloudUrl: string): NavItemType[] {
  return [
    {
      id: '5',
      href: route('inertia.glasses-guide.index'),
      linkElement: Link,
      label: "Glass's Guide",
      children: [],
      icon: NewspaperIcon,
    },
    {
      id: '6',
      href: `${cloudUrl}/nodifi/abn-lookup`,
      linkElement: 'a',
      label: 'ABN Lookup',
      children: [],
      icon: MagnifyingGlassIcon,
    },
    {
      id: '7',
      href: `${cloudUrl}/nodifi/bible`,
      linkElement: 'a',
      label: 'Nodifi Knowledge',
      children: [],
      icon: AcademicCapIcon,
    },
    {
      id: '8',
      href: `${cloudUrl}/nodifi/servicing-calculator`,
      linkElement: 'a',
      label: 'Servicing Calculator',
      children: [],
      icon: CalculatorIcon,
    },
    {
      id: '9',
      href: `${cloudUrl}/nodifi/simplekyc`,
      linkElement: 'a',
      label: 'SimpleKYC',
      children: [],
      icon: BookOpenIcon,
    },
  ];
}

function userDropdownConfig() {
  return [
    { id: '0', href: route('logout'), label: 'Logout' },
    { id: '1', href: route('inertia.settings.user'), label: 'Account Settings' },
  ];
}

export { navConfig, toolConfig, userDropdownConfig };
