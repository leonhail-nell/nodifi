import { CalculatorIcon, HomeIcon, MagnifyingGlassIcon, NewspaperIcon, UsersIcon } from '@heroicons/vue/24/outline';
import { RouteName } from 'momentum-trail/dist/types/router';
import type { FunctionalComponent } from 'vue';

export type NavItemType = {
  id: string;
  href: RouteName | '#';
  active: boolean;
  label: string;
  children: NavItemType[];
  icon: FunctionalComponent | null;
};

const navConfig: NavItemType[] = [
  { id: '0', href: 'inertia.home', active: false, label: 'Home', children: [], icon: HomeIcon },
  { id: '1', href: 'inertia.contacts', active: false, label: 'Contacts', children: [], icon: UsersIcon },
  {
    id: '2',
    href: '#',
    active: false,
    label: 'New',
    children: [
      { id: '2-0', href: 'inertia.contacts', active: false, label: 'Quote', children: [], icon: HomeIcon },
      { id: '2-1', href: 'inertia.home', active: false, label: 'Application', children: [], icon: UsersIcon },
      { id: '2-2', href: 'inertia.contacts', active: false, label: 'Tick n Flick', children: [], icon: HomeIcon },
      { id: '2-3', href: 'inertia.contacts', active: false, label: 'Scenario', children: [], icon: UsersIcon },
    ],
    icon: HomeIcon,
  },
  {
    id: '3',
    href: '#',
    active: false,
    label: 'MyApps',
    children: [
      { id: '3-0', href: 'inertia.contacts', active: false, label: 'Scenarios', children: [], icon: null },
      { id: '3-1', href: 'inertia.home', active: false, label: 'Quotes', children: [], icon: null },
      { id: '3-2', href: 'inertia.contacts', active: false, label: 'Drafts', children: [], icon: null },
      { id: '3-3', href: 'inertia.contacts', active: false, label: 'Submitted', children: [], icon: null },
      { id: '3-4', href: 'inertia.contacts', active: false, label: 'Settled', children: [], icon: null },
      { id: '3-5', href: 'inertia.contacts', active: false, label: 'Lost', children: [], icon: null },
      { id: '3-6', href: 'inertia.contacts', active: false, label: 'Archived', children: [], icon: null },
    ],
    icon: UsersIcon,
  },
  { id: '4', href: 'inertia.home', active: false, label: 'Tools', children: [], icon: NewspaperIcon },
];

const toolConfig: NavItemType[] = [
  { id: '5', href: 'inertia.home', active: false, label: 'Glass Guide', children: [], icon: NewspaperIcon },
  {
    id: '6',
    href: 'inertia.home',
    active: false,
    label: 'Servicing Calculator',
    children: [],
    icon: CalculatorIcon,
  },
  { id: '7', href: 'inertia.home', active: false, label: 'ABN Lookup', children: [], icon: MagnifyingGlassIcon },
];

const userDropdownConfig: Pick<NavItemType, 'id' | 'href' | 'label'>[] = [{ id: '8', href: 'logout', label: 'Logout' }];

export { navConfig, toolConfig, userDropdownConfig };
