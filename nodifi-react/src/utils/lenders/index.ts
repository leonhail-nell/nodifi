import { GroupItem, LenderResource, facetType } from '@/components';
import { LenderLogos } from '@/constants';
import { KeyOfLenderLogos, TypeOfApplicantType, TypeOfLoanType } from '@/types';

export interface ParseLendersInterface {
  lenders?: LenderResource[];
  applicantType?: TypeOfApplicantType | null;
  loanType?: TypeOfLoanType | null;
}

export const parseLenders = ({ lenders, applicantType, loanType }: ParseLendersInterface): GroupItem[] => {
  if (!lenders || !applicantType || !loanType) return [];

  return lenders.map((lender) => {
    const items = Object.entries(lender.facets[applicantType.toLowerCase() as facetType]).reduce(
      (accumulatedItems, [, facet]) => {
        const label = facet.data[loanType.toLowerCase()]?.label || '-';
        const summary = facet.data[loanType.toLowerCase()]?.summary || '-';

        return {
          ...accumulatedItems,
          [facet.name as string]: {
            label,
            summary,
          },
        };
      },
      {}
    );

    return {
      name: lender.name,
      logo: LenderLogos[lender.name as KeyOfLenderLogos],
      items,
    };
  });
};
