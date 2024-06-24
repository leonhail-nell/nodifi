import { GroupItem, LenderResource, facetType } from '@/components';
import { LenderLogos } from '@/constants';
import { KeyOfLenderLogos } from '@/types';
import { TypeOfNodifiBrokerBibleEnumsApplicantType, TypeOfNodifiBrokerBibleEnumsLoanType } from '@/types/enums';

export interface ParseLendersInterface {
  lenders?: LenderResource[];
  applicantType?: TypeOfNodifiBrokerBibleEnumsApplicantType | null;
  loanType?: TypeOfNodifiBrokerBibleEnumsLoanType | null;
}

export const parseLenders = ({ lenders, applicantType, loanType }: ParseLendersInterface): GroupItem[] => {
  if (!lenders || !applicantType || !loanType) return [];

  return filterLenders(
    lenders.map((lender) => {
      const items = Object.entries(lender.facets[applicantType.toLowerCase() as facetType]).reduce(
        (accumulatedItems, [, facet]) => {
          if (!facet.data[loanType.toLowerCase()]) return accumulatedItems;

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
    })
  );
};

const filterLenders = (lenders: GroupItem[]): GroupItem[] => {
  return lenders.filter((lender) => Object.keys(lender.items).length);
};
