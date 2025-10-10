import {
  facetType,
  GroupItem,
  LenderResource,
  TypeOfNodifiBrokerBibleEnumsApplicantType,
  TypeOfNodifiBrokerBibleEnumsLoanType,
} from '@nodifi/types';

export interface ParseLendersInterface {
  lenders?: LenderResource[];
  applicantType?: TypeOfNodifiBrokerBibleEnumsApplicantType | null;
  loanType?: TypeOfNodifiBrokerBibleEnumsLoanType | null;
  lenderLogos: Record<string, string>;
}

export const parseLenders = ({ lenders, applicantType, loanType, lenderLogos }: ParseLendersInterface): GroupItem[] => {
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
        logo: lenderLogos?.[lender.name],
        items,
      };
    })
  );
};

const filterLenders = (lenders: GroupItem[]): GroupItem[] => {
  return lenders.filter((lender) => Object.keys(lender.items).length);
};
