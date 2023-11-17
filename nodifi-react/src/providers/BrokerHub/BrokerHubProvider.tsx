import { GroupItem, LenderResource } from '@/components';
import { LoadingStatus } from '@/constants';
import { useLenderResources } from '@/hooks';
import { TypeOfApplicantType, TypeOfLoanType } from '@/types';
import { TypeOfNodifiEnumValuesAppLoanType } from '@/types/enums';
import { parseLenders } from '@/utils';
import { ReactElement, ReactNode, createContext, useContext, useEffect, useMemo, useState } from 'react';

export type ApplicantType = 'commercial' | 'consumer';
export type LoanType = 'secured' | 'unsecured';

interface BrokerHubContextInterface {
  loanType: TypeOfLoanType | null;
  applicantType: TypeOfApplicantType | null;
  lenders: LenderResource[] | null;
  applicableLenders: GroupItem[];
  loanCategory: string | null;
  setLoanType: (loanType: TypeOfLoanType) => void;
  setApplicantType: (applicantType: TypeOfApplicantType) => void;
  setLoanCategory: (loanCategory: TypeOfNodifiEnumValuesAppLoanType) => void;
}

interface BrokerHubProviderProps {
  children: ReactNode;
}

export const BrokerHubContext = createContext<BrokerHubContextInterface | null>(null);

export const BrokerHubProvider = ({ children }: BrokerHubProviderProps): ReactElement => {
  const {
    getLenderResources: { data, status },
  } = useLenderResources({ type: 'knowledge' });

  const [lenders, setLenders] = useState<LenderResource[]>([]);
  const [applicantType, setApplicantType] = useState<TypeOfApplicantType | null>(null);
  const [loanType, setLoanType] = useState<TypeOfLoanType | null>(null);
  const [loanCategory, setLoanCategory] = useState<TypeOfNodifiEnumValuesAppLoanType | null>(null);

  const applicableLenders = useMemo(
    () =>
      parseLenders({
        lenders: lenders?.filter(
          (lender) =>
            lender['loan-types'].includes(loanType as string) &&
            lender['applicant-types'].includes(applicantType as string)
        ),
        applicantType,
        loanType,
      }),
    [applicantType, loanType, lenders]
  );

  useEffect(() => {
    if (status === LoadingStatus.Loading) return;

    setLenders(data?.data || []);
  }, [status, data]);

  const contextValue = useMemo(
    () => ({
      applicantType,
      loanType,
      lenders,
      applicableLenders,
      loanCategory,
      setApplicantType,
      setLoanType,
      setLoanCategory,
    }),
    [loanType, applicantType, lenders, applicableLenders, loanCategory]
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
