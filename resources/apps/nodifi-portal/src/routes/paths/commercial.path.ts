import { discovery } from './discovery.paths';
import { enquiry } from './enquiry.paths';

export const commercial = {
  commercial: {
    path: 'commercial',
    href: (application: string) => `/v2/applications/${application}/commercial` as const,
    ...enquiry,
    ...discovery,
  },
};
