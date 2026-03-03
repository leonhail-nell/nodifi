import AutoStoriesOutlinedIcon from '@mui/icons-material/AutoStoriesOutlined';
import BuildOutlinedIcon from '@mui/icons-material/BuildOutlined';
import BusinessOutlined from '@mui/icons-material/BusinessOutlined';
import CorporateFareOutlinedIcon from '@mui/icons-material/CorporateFareOutlined';
import DashboardOutlined from '@mui/icons-material/DashboardOutlined';
import FolderOutlinedIcon from '@mui/icons-material/FolderOutlined';
import ForwardToInboxOutlinedIcon from '@mui/icons-material/ForwardToInboxOutlined';
import LibraryBooksOutlinedIcon from '@mui/icons-material/LibraryBooksOutlined';
import PersonOutlined from '@mui/icons-material/PersonOutlined';
import RequestQuoteOutlinedIcon from '@mui/icons-material/RequestQuoteOutlined';
import SettingsOutlinedIcon from '@mui/icons-material/SettingsOutlined';
import SmartToyOutlinedIcon from '@mui/icons-material/SmartToyOutlined';
import { nodifiPortalPaths as paths } from '@nodifi/paths/apps/nodifi-portal.paths';
import { NavigationItem } from '@nodifi/types';
import { crmDataFromUser } from '@nodifi/utils';

export const defaults = {
  perPage: 100,
  pageOptions: [10, 25, 50, 100],
} as const;

export const navigationItems = (user?: App.Data.UserData): NavigationItem[] => {
  const { isNewCRM, isMyCRM } = crmDataFromUser(user);

  const items: NavigationItem[] = [];

  if (isNewCRM) {
    items.push({ route: paths.businessDashboard.path, label: 'Dashboard', icon: DashboardOutlined });
  }

  items.push({ route: paths.applications.path, label: 'Deals', icon: FolderOutlinedIcon });

  if (isNewCRM) {
    items.push(
      { route: paths.individuals.path, label: 'Individuals', icon: PersonOutlined },
      { route: paths.organisations.path, label: 'Organisations', icon: BusinessOutlined }
    );
  }

  items.push({
    route: paths.quotes.path,
    label: 'Quotes',
    icon: RequestQuoteOutlinedIcon,
  });

  items.push({
    route: paths.brokerHub.lmgAssetFinanceKnowledge.href(),
    label: 'Knowledge',
    icon: AutoStoriesOutlinedIcon,
  });

  if (isMyCRM) {
    items.push({
      route: paths.tools.equifax.href(),
      label: 'Equifax',
      icon: CorporateFareOutlinedIcon,
    });
  }

  items.push({
    route: paths.brokerHub.path,
    label: 'Resources',
    icon: LibraryBooksOutlinedIcon,
  });

  items.push({
    route: paths.tools.path,
    label: 'Tools',
    icon: BuildOutlinedIcon,
  });

  items.push({
    route: paths.afxReferrals.path,
    label: 'Outbound Referrals',
    icon: ForwardToInboxOutlinedIcon,
  });

  items.push({
    route: paths.systemManagement.path,
    label: 'System Management',
    icon: SettingsOutlinedIcon,
  });

  if (user?.features.nodifiInsightsConsole) {
    items.push({
      route: paths.interactions.path,
      label: 'Interactions Console',
      icon: SmartToyOutlinedIcon,
    });
  }

  return items;
};

export const actionItems = (user?: App.Data.UserData): NavigationItem[] => {
  const { isNewCRM } = crmDataFromUser(user);

  const items: NavigationItem[] = [
    isNewCRM
      ? { route: paths.applications.createDeal.href(), label: 'Deal', icon: FolderOutlinedIcon }
      : { route: paths.applications.create.href(), label: 'Application', icon: FolderOutlinedIcon },
    {
      route: paths.quotes.addQuote.href(),
      label: 'Quote',
      icon: RequestQuoteOutlinedIcon,
    },
    {
      route: paths.newReferral.privateIntroducer.href(),
      label: 'Outbound Referral',
      icon: ForwardToInboxOutlinedIcon,
    },
  ];

  if (isNewCRM) {
    items.splice(
      1,
      0,
      { route: paths.individuals.create.href(), label: 'Individual', icon: PersonOutlined },
      { route: paths.organisations.create.href(), label: 'Organisation', icon: BusinessOutlined }
    );
  }

  return items;
};

export const nodifiLogos = {
  small: {
    light: `${import.meta.env.VITE_S3_URL}/img/nodifi-logo.svg`,
    dark: `${import.meta.env.VITE_S3_URL}/img/nodifi-logo.svg`,
  },
  large: {
    light: `${import.meta.env.VITE_S3_URL}/img/nodifi-logo.svg`,
    dark: `${import.meta.env.VITE_S3_URL}/img/nodifi-logo.svg`,
  },
} as const;
