import { EnumsLenderSlug, TypeOfEnumsLenderSlug } from '@/types/enums';

export const isLender = (lender: string): lender is TypeOfEnumsLenderSlug => {
  return (Object.values(EnumsLenderSlug) as string[]).includes(lender);
};
