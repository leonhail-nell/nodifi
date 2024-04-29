import { type NavItemType } from '@/Layouts';
import { features } from '@/Services/features';
import {
  AcademicCapIcon,
  ArchiveBoxIcon,
  BookOpenIcon,
  CalculatorIcon,
  ChatBubbleLeftEllipsisIcon,
  CheckBadgeIcon,
  ClipboardIcon,
  DocumentTextIcon,
  FolderIcon,
  HomeIcon,
  MagnifyingGlassIcon,
  NewspaperIcon,
  PaperAirplaneIcon,
  PencilIcon,
  PencilSquareIcon,
  PlusIcon,
  UsersIcon,
  XCircleIcon,
} from '@heroicons/vue/24/outline';
import { Link } from '@inertiajs/vue3';
import { route } from 'momentum-trail';

function navConfig(user: App.Data.UserData): NavItemType[] {
  return [
    { id: '0', href: route('inertia.home'), linkElement: Link, label: 'Home', children: [], icon: HomeIcon },
    {
      id: '1',
      href: '#',
      linkElement: 'a',
      label: 'New',
      children: [
        {
          id: '1-0',
          href: '/quotes/create',
          linkElement: Link,
          label: 'Quote',
          children: [],
          icon: ChatBubbleLeftEllipsisIcon,
          visible: features.selectQuote(user),
        },
        {
          id: '1-1',
          href: route('inertia.applications.create'),
          linkElement: Link,
          label: 'Application',
          children: [],
          icon: PencilSquareIcon,
        },
        {
          id: '1-2',
          href: '/credit-paper/create',
          linkElement: Link,
          label: 'Credit Paper',
          children: [],
          icon: ClipboardIcon,
        },
        {
          id: '1-3',
          href: route('inertia.tickflick.index'),
          linkElement: Link,
          label: 'Tick n Flick',
          children: [],
          icon: CheckBadgeIcon,
          visible: features.selectTickNFlick(user),
        },
        {
          id: '1-4',
          href: route('inertia.scenarios.create'),
          linkElement: Link,
          label: 'Scenario',
          children: [],
          icon: DocumentTextIcon,
          visible: features.selectScenario(user),
        },
      ],
      icon: PlusIcon,
    },
    {
      id: '2',
      href: '#',
      linkElement: 'a',
      label: 'MyApps',
      children: [
        {
          id: '2-0',
          href: route('inertia.scenarios.index'),
          linkElement: Link,
          label: 'Scenarios',
          children: [],
          icon: DocumentTextIcon,
          visible: features.selectScenario(user),
        },
        {
          id: '2-1',
          href: route('inertia.applications.drafts'),
          linkElement: Link,
          label: 'Drafts',
          children: [],
          icon: PencilIcon,
        },
        {
          id: '2-2',
          href: route('inertia.applications.submissions'),
          linkElement: Link,
          label: 'Submissions',
          children: [],
          icon: PaperAirplaneIcon,
        },
        {
          id: '2-3',
          href: route('inertia.applications.settled'),
          linkElement: Link,
          label: 'Settled',
          children: [],
          icon: CheckBadgeIcon,
        },
        {
          id: '2-4',
          href: route('inertia.applications.lost'),
          linkElement: Link,
          label: 'Lost',
          children: [],
          icon: XCircleIcon,
        },
        {
          id: '2-5',
          href: route('inertia.applications.archived'),
          linkElement: Link,
          label: 'Archived',
          children: [],
          icon: ArchiveBoxIcon,
        },
      ],
      icon: FolderIcon,
    },
    {
      id: '3',
      href: '/quotes',
      linkElement: Link,
      label: 'Quotes',
      children: [],
      icon: ChatBubbleLeftEllipsisIcon,
      visible: features.selectQuote(user),
    },
    {
      id: '4',
      href: '/credit-paper',
      linkElement: Link,
      label: 'Credit Papers',
      children: [],
      icon: ClipboardIcon,
      visible: features.selectCreditPapers(user),
    },
    {
      id: '5',
      href: route('inertia.contacts'),
      linkElement: Link,
      label: 'Contacts',
      children: [],
      icon: UsersIcon,
    },
  ];
}

function toolConfig(): NavItemType[] {
  return [
    {
      id: '5',
      href: route('inertia.glass-guide'),
      linkElement: Link,
      label: "Glass's Guide",
      children: [],
      icon: NewspaperIcon,
    },
    {
      id: '6',
      href: route('inertia.abn-lookup'),
      linkElement: Link,
      label: 'ABN Lookup',
      children: [],
      icon: MagnifyingGlassIcon,
    },
    {
      id: '7',
      href: '/broker-hub',
      linkElement: Link,
      label: 'Broker Hub',
      children: [],
      icon: AcademicCapIcon,
    },
    {
      id: '8',
      href: route('inertia.servicing-calculator.index'),
      linkElement: Link,
      label: 'Servicing Calculator',
      children: [],
      icon: CalculatorIcon,
    },
    {
      id: '9',
      href: route('inertia.ytd-pay-calculator'),
      linkElement: Link,
      label: 'Year to Date Pay Calculator',
      children: [],
      icon: CalculatorIcon,
    },
    {
      id: '10',
      href: route('inertia.bas-calculator'),
      linkElement: Link,
      label: 'BAS Profit Calculator',
      children: [],
      icon: CalculatorIcon,
    },
    {
      id: '11',
      href: route('inertia.statement-of-position'),
      linkElement: Link,
      label: 'Statement Of Position',
      children: [],
      icon: CalculatorIcon,
    },
    {
      id: '12',
      href: route('inertia.property-development-funding-worksheet'),
      linkElement: Link,
      label: 'Property Development Funding Worksheet',
      children: [],
      icon: CalculatorIcon,
    },
    {
      id: '13',
      href: '/simplekyc',
      linkElement: Link,
      label: 'SimpleKYC',
      children: [],
      icon: BookOpenIcon,
    },
  ];
}

function userDropdownConfig(user: App.Data.UserData) {
  return [
    { id: '1', href: route('inertia.settings.user'), label: 'User Settings' },
    {
      id: '2',
      href: route('inertia.settings.integrations.index'),
      label: 'Integration Settings',
      visible: features.selectIntegrations(user),
    },
    { id: '3', href: route('inertia.settings.group.index'), label: 'Group Settings' },
    { id: '0', href: route('logout'), label: 'Logout' },
  ];
}

export { navConfig, toolConfig, userDropdownConfig };
