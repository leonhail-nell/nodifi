import { ApplicationPages } from '@/Constants';
import {
  BriefcaseIcon,
  IdentificationIcon,
  InboxIcon,
  ShoppingCartIcon,
  Squares2X2Icon,
  UserIcon,
  WalletIcon,
} from '@heroicons/vue/24/outline';
import { route } from 'momentum-trail';
import { computed, ref, type FunctionalComponent, type Ref } from 'vue';
import { useSharedData } from '../useSharedData';

type ApplicationTab = {
  icon: FunctionalComponent;
  label: string;
  route: string;
  callback?: () => void;
};

interface UseApplicationTabs {
  selectedTab: ApplicationTab;
  applicationTabs: Ref<ApplicationTab[]>;
}

export function useApplicationTabs(guid: string): UseApplicationTabs {
  const props = useSharedData();

  const currentRoute = computed(() => {
    const routeParts = props.route.split('.');

    return routeParts[routeParts.length - 1];
  });

  const applicationTabs: Ref<ApplicationTab[]> = ref([
    {
      icon: UserIcon,
      label: ApplicationPages.People,
      route: route('inertia.applications.people', guid),
    },
    {
      icon: BriefcaseIcon,
      label: ApplicationPages.AssetsLiabilities,
      route: route('inertia.applications.assets', guid),
    },
    {
      icon: ShoppingCartIcon,
      label: ApplicationPages.GeneralExpenses,
      route: route('inertia.applications.expenses', guid),
    },
    {
      icon: WalletIcon,
      label: ApplicationPages.Purchases,
      route: route('inertia.applications.purchases', guid),
    },
    {
      icon: IdentificationIcon,
      label: ApplicationPages.References,
      route: route('inertia.applications.references', guid),
    },
    {
      icon: Squares2X2Icon,
      label: ApplicationPages.Servicing,
      route: route('inertia.applications.services', guid),
    },
    {
      icon: InboxIcon,
      label: ApplicationPages.LoanDetails,
      route: route('inertia.applications.loan-details', guid),
    },
  ]);

  const selectedTab = applicationTabs.value.find((t) =>
    t.route.includes(currentRoute.value as string)
  ) as ApplicationTab;

  return {
    selectedTab,
    applicationTabs,
  };
}
