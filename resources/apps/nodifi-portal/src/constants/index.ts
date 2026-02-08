import BuildOutlinedIcon from '@mui/icons-material/BuildOutlined';
import BusinessOutlined from '@mui/icons-material/BusinessOutlined';
import FolderOutlinedIcon from '@mui/icons-material/FolderOutlined';
import ForwardToInboxOutlinedIcon from '@mui/icons-material/ForwardToInboxOutlined';
import PersonOutlined from '@mui/icons-material/PersonOutlined';
import RequestQuoteOutlinedIcon from '@mui/icons-material/RequestQuoteOutlined';
import SchoolOutlinedIcon from '@mui/icons-material/SchoolOutlined';
import SettingsOutlinedIcon from '@mui/icons-material/SettingsOutlined';
import SmartToyOutlinedIcon from '@mui/icons-material/SmartToyOutlined';
import WorkspacesOutlined from '@mui/icons-material/WorkspacesOutlined';
import { nodifiPortalPaths as paths } from '@nodifi/paths/apps/nodifi-portal.paths';
import { NavigationItem } from '@nodifi/types';
import { crmDataFromUser } from '@nodifi/utils';

export const defaults = {
  perPage: 100,
  pageOptions: [10, 25, 50, 100],
} as const;

export const navigationItems = (user?: App.Data.UserData): NavigationItem[] => {
  const items: NavigationItem[] = [
    { route: paths.applications.path, label: 'Applications', icon: FolderOutlinedIcon },
    { route: paths.afxReferrals.path, label: 'Outbound Referrals', icon: ForwardToInboxOutlinedIcon },
    {
      route: paths.quotes.path,
      label: 'Quotes',
      icon: RequestQuoteOutlinedIcon,
    },
    {
      route: paths.brokerHub.path,
      label: 'Broker Hub',
      icon: SchoolOutlinedIcon,
    },
    {
      route: paths.tools.path,
      label: 'Tools',
      icon: BuildOutlinedIcon,
    },
    {
      route: paths.systemManagement.path,
      label: 'System Management',
      icon: SettingsOutlinedIcon,
    },
  ];

  if (user?.features.nodifiInsightsConsole) {
    items.push({
      route: paths.interactions.path,
      label: 'Interactions Console',
      icon: SmartToyOutlinedIcon,
    });
  }

  if (crmDataFromUser(user).isNewCRM) {
    items.shift();

    items.unshift(
      { route: paths.deals.path, label: 'Deals', icon: FolderOutlinedIcon },
      { route: paths.individuals.path, label: 'Individuals', icon: PersonOutlined },
      { route: paths.organisations.path, label: 'Organisations', icon: BusinessOutlined },
      { route: paths.groups.path, label: 'Groups', icon: WorkspacesOutlined }
    );
  }

  return items;
};

export const actionItems = (user?: App.Data.UserData): NavigationItem[] => {
  const items: NavigationItem[] = [
    {
      route: paths.applications.create.href(),
      label: 'Application',
      icon: FolderOutlinedIcon,
    },
    {
      route: paths.quotes.addQuote.href(),
      label: 'Quote',
      icon: RequestQuoteOutlinedIcon,
    },
    {
      route: paths.newReferral.href(),
      label: 'Outbound Referral',
      icon: ForwardToInboxOutlinedIcon,
    },
  ];

  if (crmDataFromUser(user).isNewCRM) {
    items[0] = {
      route: paths.deals.create.href(),
      label: 'Deal',
      icon: FolderOutlinedIcon,
    };
    items.splice(
      1,
      0,
      { route: paths.individuals.create.href(), label: 'Individual', icon: PersonOutlined },
      { route: paths.organisations.create.href(), label: 'Organisation', icon: BusinessOutlined },
      { route: paths.groups.create.href(), label: 'Groups', icon: WorkspacesOutlined }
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
