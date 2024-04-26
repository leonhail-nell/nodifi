import { CreditPaperWizardSchemaType } from '@/pages/CommercialLending/CreditPapers/CreditPaperWizard.schema';
import { useHttpClientContext } from '@/providers';
import { useMutation, useQueryClient } from '@tanstack/react-query';

type UpdateCreditPaperRequest = {
  name: string;
  reportData: {
    introduction: {
      text: string;
      enabled: boolean;
    };
    businessBackground: {
      text: string;
      enabled: boolean;
    };
    managementExperience: {
      text: string;
      enabled: boolean;
    };
    structure: {
      scorecard: boolean;
      annualisedDataComments: boolean;
      financialAnalysis: boolean;
      treeStructure: boolean;
    };
    proposedScenario: {
      includeScenario: boolean;
      id: string;
      servicing: boolean;
      commentary: boolean;
    };
    businessDetails: {
      id: string;
      details: boolean;
      financialScorecard: boolean;
      financialAnalysis: boolean;
    }[];
    personDetails: {
      id: string;
      personalDetails: boolean;
      idInformation: boolean;
      creditInformation: boolean;
      addressHistory: boolean;
      assetsAndLiabilities: boolean;
      generalExpenses: boolean;
    }[];
    businessFeasibilities: {
      id: string;
      calculators: {
        id: string;
        enabled: boolean;
      }[];
    }[];
    personFeasibilities: {
      id: string;
      calculators: {
        id: string;
        enabled: boolean;
      }[];
    }[];
  };
};

const transformRequest = (data: CreditPaperWizardSchemaType): UpdateCreditPaperRequest => {
  return {
    name: data.documentSetup.documentName,
    reportData: {
      introduction: {
        text: data.documentSetup.introduction.text,
        enabled: data.documentSetup.introduction.enabled,
      },
      businessBackground: {
        text: data.documentSetup.businessBackground.text,
        enabled: data.documentSetup.businessBackground.enabled,
      },
      managementExperience: {
        text: data.documentSetup.managementExperience.text,
        enabled: data.documentSetup.managementExperience.enabled,
      },
      structure: {
        scorecard: !!data.businessAndFacilityDetails.consolidatedGroup?.scorecard,
        annualisedDataComments: !!data.businessAndFacilityDetails.consolidatedGroup?.annualisedDataComments,
        financialAnalysis: !!data.businessAndFacilityDetails.consolidatedGroup?.financialAnalysis,
        treeStructure: data.businessAndFacilityDetails.roleTree,
      },
      proposedScenario: {
        includeScenario: data.businessAndFacilityDetails.includeScenario,
        id: data.businessAndFacilityDetails.scenario ?? '',
        servicing: data.businessAndFacilityDetails.servicing,
        commentary: data.businessAndFacilityDetails.commentary,
      },
      businessDetails: data.businessAndFacilityDetails.businessDetails.map((business) => ({
        id: business.id,
        details: business.details,
        financialScorecard: business.financialScorecard,
        financialAnalysis: business.financialAnalysis,
      })),
      personDetails: data.annexures.peopleDetails.map((person) => ({
        id: person.id,
        personalDetails: person.personalDetails,
        idInformation: person.idInformation,
        creditInformation: person.creditInformation,
        addressHistory: person.addressHistory,
        assetsAndLiabilities: person.assetsAndLiabilities,
        generalExpenses: person.generalExpenses,
      })),
      businessFeasibilities: data.annexures.businessFeasibilities.map((business) => ({
        id: business.id,
        calculators: business.calculators.map((calculator) => ({
          id: calculator.id,
          enabled: calculator.enabled,
        })),
      })),
      personFeasibilities: data.annexures.personFeasibilities.map((person) => ({
        id: person.id,
        calculators: person.calculators.map((calculator) => ({
          id: calculator.id,
          enabled: calculator.enabled,
        })),
      })),
    },
  };
};

export const useUpdateCreditPaper = () => {
  const { client } = useHttpClientContext();
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: ({
      application,
      creditPaper,
      data,
    }: {
      application: string;
      creditPaper: string;
      data: CreditPaperWizardSchemaType;
    }): Promise<App.ApplicationForms.CreditPapers.Data.Responses.CreditPaperData> =>
      client.patch(`applications/${application}/forms/credit-papers/${creditPaper}`, transformRequest(data)),
    onSuccess: () => {
      queryClient.invalidateQueries({ queryKey: ['useCreditPapers'] });
      queryClient.invalidateQueries({ queryKey: ['useCreditPaper'] });
    },
  });
};
