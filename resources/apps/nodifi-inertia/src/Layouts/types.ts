import type { InertiaLinkProps } from '@inertiajs/vue3';
import type { RouteName } from 'momentum-trail/dist/types/router';
import type { DefineComponent, FunctionalComponent } from 'vue';

export type NavItemType = {
  id: string;
  href: RouteName | '#' | string;
  linkElement: DefineComponent<InertiaLinkProps> | 'a';
  label: string;
  children: NavItemType[];
  icon: FunctionalComponent | null;
  visible?: boolean;
};
