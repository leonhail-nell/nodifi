import {
  EditScenarioEntityFacilitySchemaType,
  EditScenarioEntitySchemaType,
  EditScenarioEntitySecuritySchemaType,
} from '@/components/Blocks/CommercialLending/Scenarios/EditScenarioEntity.schema';
import { useHttpClientContext } from '@/providers';
import { useQuery } from '@tanstack/react-query';

const transformFacility = (
  facility: App.Data.CommercialScenarios.FacilityData
): EditScenarioEntityFacilitySchemaType => {
  return {
    key: facility.key,
    product: facility.product,
    lender: {
      created: false,
      value: facility.lender,
      label: facility.lender,
    },
    existingLoan: facility.existingLoan?.value ?? '',
    existingRepayment: facility.existingRepayment?.value ?? '',
    proposedLoan: facility.proposedLoan?.value ?? '',
    proposedRepayment: facility.proposedRepayment?.value ?? '',
    securedBy: facility.securedBy.map((security) => ({ key: security })),
  };
};

const transformSecurity = (
  security: App.Data.CommercialScenarios.SecurityData
): EditScenarioEntitySecuritySchemaType => {
  return {
    key: security.key,
    description: security.description,
  };
};

const transformScenarioEntity = (
  entity: App.ApplicationForms.CommercialScenarios.Data.Responses.CommercialScenarioEntityData
): EditScenarioEntitySchemaType => {
  return {
    businessId: entity.business.id,
    name: entity.business.legalEntityName,
    facilities: entity.facilities.map(transformFacility),
    securities: entity.securities.map(transformSecurity),
  };
};

export const useScenarioEntity = (application?: string, scenario?: string, entity?: string) => {
  const { client } = useHttpClientContext();

  return useQuery({
    queryKey: ['useScenarioEntity', application, scenario, entity],
    queryFn: (): Promise<App.ApplicationForms.CommercialScenarios.Data.Responses.CommercialScenarioEntityData> =>
      client.get(
        `applications/${application}/forms/commercial-scenarios/${scenario}/commercial-scenario-entities/${entity}`
      ),
    enabled: !!application && !!scenario && !!entity,
    select: transformScenarioEntity,
  });
};
