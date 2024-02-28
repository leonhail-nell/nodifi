import { GroupItem } from '@/components';
import { useLenderResources } from '@/hooks';
import {
  NodifiBrokerBibleEnumsLoanType,
  TypeOfNodifiBrokerBibleEnumsApplicantType,
  TypeOfNodifiBrokerBibleEnumsCategory,
  TypeOfNodifiBrokerBibleEnumsIndustry,
  TypeOfNodifiBrokerBibleEnumsLoanType,
  TypeOfNodifiEnumValuesAppLoanType,
} from '@/types/enums';
import { parseLenders } from '@/utils';
import { ReactElement, ReactNode, createContext, useContext, useMemo, useState } from 'react';

interface BrokerHubContextInterface {
  loanType?: TypeOfNodifiBrokerBibleEnumsLoanType | null;
  applicantType?: TypeOfNodifiBrokerBibleEnumsApplicantType | null;
  classification?: TypeOfNodifiBrokerBibleEnumsCategory | null;
  industry?: TypeOfNodifiBrokerBibleEnumsIndustry | null;
  parsedLenders: GroupItem[];
  loanCategory?: string | null;
  setLoanType: (loanType: TypeOfNodifiBrokerBibleEnumsLoanType | null) => void;
  setApplicantType: (applicantType: TypeOfNodifiBrokerBibleEnumsApplicantType) => void;
  setClassification: (classification: TypeOfNodifiBrokerBibleEnumsCategory | null) => void;
  setIndustry: (industry: TypeOfNodifiBrokerBibleEnumsIndustry | null) => void;
  setLoanCategory: (loanCategory: TypeOfNodifiEnumValuesAppLoanType | TypeOfNodifiBrokerBibleEnumsLoanType) => void;
}

interface BrokerHubProviderProps {
  children: ReactNode;
}

export const BrokerHubContext = createContext<BrokerHubContextInterface | null>(null);

export const BrokerHubProvider = ({ children }: BrokerHubProviderProps): ReactElement => {
  const [applicantType, setApplicantType] = useState<TypeOfNodifiBrokerBibleEnumsApplicantType | null>();
  const [loanType, setLoanType] = useState<TypeOfNodifiBrokerBibleEnumsLoanType | null>();
  const [classification, setClassification] = useState<TypeOfNodifiBrokerBibleEnumsCategory | null>();
  const [industry, setIndustry] = useState<TypeOfNodifiBrokerBibleEnumsIndustry | null>();
  const [loanCategory, setLoanCategory] = useState<string | null>();

  const { data: lenders } = useLenderResources({
    type: 'lender_hub',
    applicantType,
    loanType,
    classification,
    industry,
  });

  const parsedLenders = useMemo(
    () =>
      parseLenders({
        lenders: lenders?.data,
        applicantType,
        loanType:
          loanType === NodifiBrokerBibleEnumsLoanType.NoDoc
            ? ('no-doc' as TypeOfNodifiBrokerBibleEnumsLoanType)
            : loanType,
      }),
    [lenders, applicantType, loanType]
  );

  const contextValue = useMemo(
    () => ({
      parsedLenders,
      applicantType,
      loanType,
      classification,
      industry,
      loanCategory,
      setApplicantType,
      setLoanType,
      setLoanCategory,
      setClassification,
      setIndustry,
    }),
    [loanType, applicantType, classification, industry, loanCategory, parsedLenders]
  );

  return <BrokerHubContext.Provider value={contextValue}>{children}</BrokerHubContext.Provider>;
};

export const useBrokerHubContext = () => {
  const context = useContext(BrokerHubContext);

  if (!context) {
    throw new Error('useBrokerHubContext must be used within a BrokerHubProvider');
  }

  return context;
};
