import { ApplicationInertia, ApplicationPages } from '@/Constants';
import {
  BriefcaseIcon,
  CalculatorIcon,
  DocumentIcon,
  IdentificationIcon,
  InboxIcon,
  ShoppingCartIcon,
  Squares2X2Icon,
  UserGroupIcon,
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
  applicationRoot: Ref<string>;
}

export function useApplicationTabs(application: Partial<App.Data.Applications.ApplicationData>): UseApplicationTabs {
  const props = useSharedData();

  const currentRoute = computed(() => {
    const routeParts = props.route.split('.');

    return routeParts[routeParts.length - 1];
  });

  const applicationTabs: Ref<ApplicationTab[]> = ref([
    {
      icon: InboxIcon,
      label: ApplicationPages.LoanDetails,
      route: route(ApplicationInertia.LoanDetails, application.guid),
    },
    ...(application.isCommercial
      ? [
          {
            icon: UserGroupIcon,
            label: ApplicationPages.Roles,
            route: route(ApplicationInertia.Roles, application.guid),
          },
        ]
      : []),
    ...(!application.isCommercial
      ? [
          {
            icon: UserIcon,
            label: ApplicationPages.People,
            route: route(ApplicationInertia.People, application.guid),
          },
        ]
      : []),
    ...(!application.isCommercial
      ? [
          {
            icon: BriefcaseIcon,
            label: ApplicationPages.AssetsLiabilities,
            route: route(ApplicationInertia.AssetsLiabilities, application.guid),
          },
        ]
      : []),
    ...(!application.isCommercial
      ? [
          {
            icon: ShoppingCartIcon,
            label: ApplicationPages.GeneralExpenses,
            route: route(ApplicationInertia.GeneralExpenses, application.guid),
          },
        ]
      : []),
    ...(!['Business Funding', 'Personal Loan'].includes(application.type as string)
      ? [
          {
            icon: WalletIcon,
            label: ApplicationPages.Purchases,
            route: route(ApplicationInertia.Purchases, application.guid),
          },
        ]
      : []),
    {
      icon: IdentificationIcon,
      label: ApplicationPages.References,
      route: route(ApplicationInertia.References, application.guid),
    },
    ...(!application.isCommercial
      ? [
          {
            icon: Squares2X2Icon,
            label: ApplicationPages.Servicing,
            route: route(ApplicationInertia.Servicing, application.guid),
          },
        ]
      : []),
    ...(props.user.userSettings.internal
      ? [
          {
            icon: CalculatorIcon,
            label: ApplicationPages.LoanCalculator,
            route: route(ApplicationInertia.LoanCalculator, application.guid),
          },
        ]
      : []),
    {
      icon: DocumentIcon,
      label: ApplicationPages.Documents,
      route: route(ApplicationInertia.Documents, application.guid),
    },
  ]);

  const applicationRoot = computed(() => route(ApplicationInertia.LoanDetails, application.guid));

  const selectedTab = applicationTabs.value.find((t) =>
    t.route.includes(currentRoute.value as string)
  ) as ApplicationTab;

  return {
    selectedTab,
    applicationTabs,
    applicationRoot,
  };
}
