import { EnumsLenderSlug, TypeOfEnumsLenderSlug } from '@nodifi/types';

export const isLender = (lender: string): lender is TypeOfEnumsLenderSlug => {
  return (Object.values(EnumsLenderSlug) as string[]).includes(lender);
};
