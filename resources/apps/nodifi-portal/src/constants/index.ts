import { paths } from '@/routes/paths';
import BuildOutlinedIcon from '@mui/icons-material/BuildOutlined';
import FolderOutlinedIcon from '@mui/icons-material/FolderOutlined';
import ForwardToInboxOutlinedIcon from '@mui/icons-material/ForwardToInboxOutlined';
import RequestQuoteOutlinedIcon from '@mui/icons-material/RequestQuoteOutlined';
import SchoolOutlinedIcon from '@mui/icons-material/SchoolOutlined';
import SettingsOutlinedIcon from '@mui/icons-material/SettingsOutlined';

export const defaults = {
  perPage: 100,
  pageOptions: [10, 25, 50, 100],
} as const;

export const navigationItems = (user?: App.Data.UserData) => [
  { route: paths.applications.path, label: 'Applications', icon: FolderOutlinedIcon },
  { route: paths.afxReferrals.path, label: 'AFX Referrals', icon: ForwardToInboxOutlinedIcon },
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
  ...(user?.features.nodifiInsights
    ? [
        {
          route: paths.insights.chat.href(),
          label: 'AI Chat',
          icon: SchoolOutlinedIcon,
        },
      ]
    : []),
];

export const actionItems = [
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
    label: "New Tick'n'Flick Referral",
    icon: ForwardToInboxOutlinedIcon,
  },
];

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
