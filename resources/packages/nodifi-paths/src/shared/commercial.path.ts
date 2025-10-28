import { creditPapers } from './creditPapers.path';
import { discovery } from './discovery.paths';
import { enquiry } from './enquiry.paths';
import { feasibility } from './feasibility.path';
import { scenarios } from './scenarios.path';

export const commercial = {
  commercial: {
    path: 'commercial',
    href: (application: string) => `/v2/applications/${application}/commercial` as const,
    ...enquiry,
    ...discovery,
    ...feasibility,
    ...scenarios,
    ...creditPapers,
  },
} as const;
