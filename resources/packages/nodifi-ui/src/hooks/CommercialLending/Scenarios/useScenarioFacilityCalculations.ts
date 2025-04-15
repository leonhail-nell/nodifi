import { TypeOfEnumsCommercialLendingFacilityType, TypeOfEnumsCommercialLendingRepaymentType } from '@nodifi/types';
import { useQuery } from '@tanstack/react-query';
import { useHttpClientContext } from '../../../providers';

export interface ScenarioFacilityCalculationsParams {
  application?: string;
  scenario?: string;
  entity?: string;
  data?: {
    type: TypeOfEnumsCommercialLendingFacilityType;
    existing: {
      amountFinanced: string;
      term: number;
      repaymentType: TypeOfEnumsCommercialLendingRepaymentType;
      interestRate: string;
      interestRateBuffer: string;
    };
    proposed: {
      amountFinanced: string;
      term: number;
      repaymentType: TypeOfEnumsCommercialLendingRepaymentType;
      interestRate: string;
      interestRateBuffer: string;
    };
  };
}

export const useScenarioFacilityCalculations = ({
  application,
  scenario,
  entity,
  data,
}: ScenarioFacilityCalculationsParams) => {
  const { client } = useHttpClientContext();

  return useQuery({
    enabled: !!data,
    queryKey: [
      'applications',
      application,
      'forms',
      'commercial-scenarios',
      scenario,
      'commercial-scenario-entities',
      entity,
      'commercial-scenario-facilities',
      data,
    ],
    queryFn:
      (): Promise<App.ApplicationForms.CommercialScenarios.Data.Facilities.CalculateScenarioFacilityRepaymentsData> =>
        client.post(
          `applications/${application}/forms/commercial-scenarios/${scenario}/commercial-scenario-entities/${entity}/facilities/calculate-repayments`,
          data
        ),
  });
};
