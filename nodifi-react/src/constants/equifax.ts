import { NavigationCardProps } from '@/components';
import { BusinessOutlined, DirectionsCarOutlined, Star } from '@mui/icons-material';

export const EQUIFAX_FILTER_REPORT_DEFAULT_VALUE = 'All Reports';
export const EQUIFAX_FILTER_USER_DEFAULT_VALUE = 'All Users';

export const EquifaxReportTypeMap: NavigationCardProps[] = [
  {
    title: 'Score Seeker',
    type: 'vertical',
    description: 'Small summary report that only returns credit scores.',
    route: 'score-seeker',
    icon: Star,
    chip: {
      label: '$2.37',
    },
  },
  {
    title: 'Equifax Apply',
    type: 'vertical',
    description: 'In depth report of an individuals credit history.',
    icon: DirectionsCarOutlined,
    chip: {
      label: '$7.50',
    },
  },
  {
    title: 'Equifax Commercial Apply',
    type: 'vertical',
    description: 'In depth credit report optimised for commercial customers.',
    icon: BusinessOutlined,
    disabled: true,
    chip: {
      label: '$7.50',
    },
  },
  {
    title: 'Company File (Current)',
    type: 'vertical',
    description: 'Retrieve detailed company details to understand a company you are working with.',
    disabled: true,
    icon: Star,
    chip: {
      label: 'Coming Soon',
    },
  },
  {
    title: 'Company File (Comprehensive)',
    type: 'vertical',
    description: "Company File (Current) plus previous places of business and previous key people's details.",
    disabled: true,
    icon: Star,
    chip: {
      label: 'Coming Soon',
    },
  },
  {
    title: 'PPSR Search',
    type: 'vertical',
    description: 'Retrieve information from the Personal Property Securities Register.',
    disabled: true,
    icon: Star,
    chip: {
      label: 'Coming Soon',
    },
  },
];
