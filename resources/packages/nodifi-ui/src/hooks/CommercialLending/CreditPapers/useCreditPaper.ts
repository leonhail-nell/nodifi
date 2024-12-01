import { useHttpClientContext } from '@/providers';
import { CreditPaperWizardSchemaType } from '@/schemas';
import { useQuery } from '@tanstack/react-query';

const transformResponse = (
  data: App.ApplicationForms.CreditPapers.Data.Responses.CreditPaperData
): CreditPaperWizardSchemaType => {
  return {
    isDraft: data.isDraft,
    reportUrl: data.reportUri,
    documentSetup: {
      documentName: data.name,
      introduction: {
        enabled: data.reportData.introduction.enabled,
        text: data.reportData.introduction.text,
      },
      businessBackground: {
        enabled: data.reportData.businessBackground.enabled,
        text: data.reportData.businessBackground.text,
      },
      managementExperience: {
        enabled: data.reportData.managementExperience.enabled,
        text: data.reportData.managementExperience.text,
      },
    },
    businessAndFacilityDetails: {
      consolidatedGroup: {
        scorecard: data.reportData.structure.scorecard,
        annualisedDataComments: data.reportData.structure.annualisedDataComments,
        financialAnalysis: data.reportData.structure.financialAnalysis,
      },
      roleTree: data.reportData.structure.treeStructure,
      businessDetails: data.reportData.businessDetails.map((businessDetails) => ({
        id: businessDetails.id,
        name: businessDetails.name,
        details: businessDetails.details,
        financialScorecard: businessDetails.financialScorecard,
        financialAnalysis: businessDetails.financialAnalysis,
      })),
      includeScenario: data.reportData.proposedScenario.includeScenario,
      scenario: data.reportData.proposedScenario.id,
      servicing: data.reportData.proposedScenario.servicing,
      commentary: data.reportData.proposedScenario.commentary,
    },
    annexures: {
      businessFeasibilities: data.reportData.businessFeasibilities,
      personFeasibilities: data.reportData.personFeasibilities,
      peopleDetails: data.reportData.personDetails.map((personDetails) => ({
        id: personDetails.id,
        name: personDetails.name,
        personalDetails: personDetails.personalDetails,
        idInformation: personDetails.idInformation,
        creditInformation: personDetails.creditInformation,
        addressHistory: personDetails.addressHistory,
        assetsAndLiabilities: personDetails.assetsAndLiabilities,
        incomes: personDetails.incomes,
        generalExpenses: personDetails.generalExpenses,
      })),
    },
  };
};

export const useCreditPaper = (application?: string, creditPaper?: string, options?: { useErrorBoundary: boolean }) => {
  const { client } = useHttpClientContext();

  return useQuery({
    queryKey: ['applications', application, 'forms', 'credit-papers', creditPaper],
    queryFn: (): Promise<App.ApplicationForms.CreditPapers.Data.Responses.CreditPaperData> =>
      client.get(`applications/${application}/forms/credit-papers/${creditPaper}`),
    enabled: !!application && !!creditPaper,
    select: transformResponse,
    ...options,
  });
};
