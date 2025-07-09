import { useGenerateBrokerAcknowledgement } from '@cy/mocks/useGenerateBrokerAcknowledgement.mock';
import { useGetBrokerAcknowledgementRecipients } from '@cy/mocks/useGetBrokerAcknowledgementRecipients.mock';
import { useAbnSearch } from './useAbnSearch.mock';
import { useAccessibleGroups } from './useAccessibleGroups.mock';
import { useAccessibleUsers } from './useAccessibleUsers.mock';
import { useAccommodationExpenses } from './useAccommodationExpenses.mock';
import { useAddPolicy } from './useAddPolicy.mock';
import { useAddPrimaryBorrower } from './useAddPrimaryBorrower.mock';
import { useAddPurchaseAsset } from './useAddPurchaseAsset.mock';
import { useAddSpv } from './useAddSpv.mock';
import { useAddressAutocomplete } from './useAddressAutocomplete.mock';
import { useApplicants } from './useApplicants.mock';
import { useApplication } from './useApplication.mock';
import { useApplicationQuotes } from './useApplicationQuotes.mock';
import { useAssetsAndLiabilities } from './useAssetsAndLiabilities.mock';
import { useBASCalculator } from './useBASCalculator.mock';
import { useBrokerHub } from './useBrokerHub.mock';
import { useBusiness } from './useBusiness.mock';
import { useCalculateDebtServicing } from './useCalculateDebtServicing';
import { useChangeApplicationType } from './useChangeApplicationType.mock';
import { useCommercialEntities } from './useCommercialEntities.mock';
import { useCommercialLenders } from './useCommercialLenders.mock';
import { useCommercialScenarios } from './useCommercialScenarios';
import { useCommercialScenariosAvailableBusinesses } from './useCommercialScenariosAvailableBusinesses';
import { useCommercialScenariosAvailableScorecards } from './useCommercialScenariosAvailableScorecards';
import { useCommercialScenariosAvailableSecuritiesOwners } from './useCommercialScenariosAvailableSecuritiesOwners';
import { useCommercialScenariosEntities } from './useCommercialScenariosEntities';
import { useCommercialScenariosFacilites } from './useCommercialScenariosFacilities';
import { useCommercialScenariosFacilityCalculatiuons } from './useCommercialScenariosFacilityCalculations';
import { useCommercialScenariosSecurities } from './useCommercialScenariosSecurities';
import { useCopyableAddressHistories } from './useCopyableAddressHistories.mock';
import { useCopyableAddresses } from './useCopyableAddresses.mock';
import { useCreateCreditPaperApplication } from './useCreateCreditPaperApplication.mock';
import { useCreateApplicationQuote } from './useCreateApplicationQuote.mock';
import { useCreateCoPilotApplication } from './useCreateCoPilotApplication.mock';
import { useCreateLoanCalculator } from './useCreateLoanCalculator.mock';
import { useCreateSubmissionAcknowledgements } from './useCreateSubmissionAcknowledgements.mock';
import { useCreditPaper } from './useCreditPaper.mock';
import { useCreditPaperGroupUsers } from './useCreditPaperGroupUsers.mock';
import { useCreditPapers } from './useCreditPapers.mock';
import { useCurrentUser } from './useCurrentUser.mock';
import { useCustomer } from './useCustomer.mock';
import { useDeletePolicy } from './useDeletePolicy.mock';
import { useDeletePurchaseAsset } from './useDeletePurchaseAsset.mock';
import { useDownloadBrokerageAndOriginationFeeInvoice } from './useDownloadBrokerageAndOriginationFeeInvoice.mock';
import { useDownloadBusinessStatementOfPosition } from './useDownloadBusinessStatementOfPosition.mock';
import { useDownloadPersonStatementOfPosition } from './useDownloadPersonStatementOfPosition.mock';
import { useEditFinancialScorecardCalculator } from './useEditFinancialScorecardCalculator.mock';
import { useEditMonthlyLivingExpenses } from './useEditMonthlyLivingExpenses.mock';
import { useEnquiry } from './useEnquiry.mock';
import { useEquifax } from './useEquifax.mock';
import { useExecuteReferralHubAgreement } from './useExecuteReferralHubAgreement.mock';
import { useFinancialScorecard } from './useFinancialScorecard.mock';
import { useFormulas } from './useFormulas';
import { useGetAmortisationCalculator } from './useGetAmortisationCalculator.mock';
import { useGetApplicationQuote } from './useGetApplicationQuote.mock';
import { useGetApplicationType } from './useGetApplicationType.mock';
import { useGetBankStatements } from './useGetBankStatements.mock';
import { useGetBidDetails } from './useGetBidDetails.mock';
import { useGetBidSecondaryLender } from './useGetBidSecondaryLender.mock';
import { useGetBusinessesAttached } from './useGetBusinessesAttached.mock';
import { useGetCalculator } from './useGetCalculator.mock';
import { useGetCalculatorApplicants } from './useGetCalculatorApplicants.mock';
import { useGetCpddDetails } from './useGetCpddDetails.mock';
import { useGetFinancialAnalysis } from './useGetFinancialAnalysis.mock';
import { useGetFinancialScorecardCalculator } from './useGetFinancialScorecardCalculator.mock';
import { useGetIndividualBusinessDetails } from './useGetIndividualBusinessDetails.mock';
import { useGetLenderFlow } from './useGetLenderFlow.mock';
import { useGetLenderSubmission } from './useGetLenderSubmission.mock';
import { useGetLenderSubmissionNotes } from './useGetLenderSubmissionNotes.mock';
import { useGetLenderSubmissions } from './useGetLenderSubmissions.mock';
import { useGetLoanCalculator } from './useGetLoanCalculator.mock';
import { useGetLoanSpecificDetails } from './useGetLoanSpecificDetails.mock';
import { useGetOwnedReferralHub } from './useGetOwnedReferralHub.mock';
import { useGetOwnedReferralHubAgreement } from './useGetOwnedReferralHubAgreement.mock';
import { useGetPayoutDetails } from './useGetPayoutDetails.mock';
import { useGetPolicy } from './useGetPolicy.mock';
import { useGetPrivacyAndCreditGuideRecipients } from './useGetPrivacyAndCreditGuideRecipients.mock';
import { useGetPurchaseAsset } from './useGetPurchaseAsset.mock';
import { useGetQuoteTemplates } from './useGetQuoteTemplates.mock';
import { useGetQuotes } from './useGetQuotes.mock';
import { useGetReferral } from './useGetReferral.mock';
import { useGetReferralHubAgreement } from './useGetReferralHubAgreement.mock';
import { useGetReferralHubAgreements } from './useGetReferralHubAgreements.mock';
import { useGetReferralHubs } from './useGetReferralHubs.mock';
import { useGetReferralStatistics } from './useGetReferralStatistics.mock';
import { useGetReferrals } from './useGetReferrals.mock';
import { useGetRoleTreeBusinesses } from './useGetRoleTreeBusinesses.mock';
import { useGetSecurities } from './useGetSecurities.mock';
import { useGetServicingDetails } from './useGetServicingDetails.mock';
import { useGetSubmissionAcknowledgements } from './useGetSubmissionAcknowledgements.mock';
import { useGetTheme } from './useGetTheme.mock';
import { useGetUnmappedLiabilities } from './useGetUnmappedLiabilities.mock';
import { useGlassGuide } from './useGlassGuide.mock';
import { useIncome } from './useIncome.mock';
import { useIncomes } from './useIncomes.mock';
import { useIndividualDetails } from './useIndividualDetails.mock';
import { useLenders } from './useLenders.mock';
import { useLoanPayoutDetails } from './useLoanPayoutDetails.mock';
import { useMonthlyLivingExpenses } from './useMonthlyLivingExpenses.mock';
import { useNode } from './useNode.mock';
import { usePaginatedBusinessesCalculator } from './usePaginatedBusinessesCalculator.mock';
import { usePaginatedPeopleCalculator } from './usePaginatedPeopleCalculator.mock';
import { usePaginatedScenarios } from './usePaginatedScenarios.mock';
import { usePeople } from './usePeople.mock';
import { usePerson } from './usePerson.mock';
import { usePersonAddresses } from './usePersonAddresses.mock';
import { usePreferencesAndPriorities } from './usePreferencesAndPriorities.mock';
import { usePrimaryEntity } from './usePrimaryEntity.mock';
import { useReferences } from './useReferences.mock';
import { useRoleTree } from './useRoleTree.mock';
import { useSaveLoanCalculator } from './useSaveLoanCalculator.mock';
import { useSendBid } from './useSendBid.mock';
import { useSendFactFind } from './useSendFactFind.mock';
import { useSendPrivacyAndCreditGuide } from './useSendPrivacyAndCreditGuide.mock';
import { useServiceabilityCalculator } from './useServiceabilityCalculator.mock';
import { useSimpleKYC } from './useSimpleKYC.mock';
import { useStatementOfPosition } from './useStatementOfPosition.mock';
import { useStatementOfPositionPrefillPersonAssetsLiabilities } from './useStatementOfPositionPrefillPersonAssetsLiabilities.mock';
import { useStructure } from './useStructure.mock';
import { useSubmitApiStatus } from './useSubmitApiStatus.mock';
import { useSubmitCoPilotApplication } from './useSubmitCoPilotApplication.mock';
import { useSuggestedTarget } from './useSuggestedTarget.mock';
import { useTerminateAgreement } from './useTerminateAgreement.mock';
import { useToggleApplicationLocked } from './useToggleApplicationLocked.mock';
import { useUpdateBidDetails } from './useUpdateBidDetails.mock';
import { useUpdateCreditPaper } from './useUpdateCreditPaper.mock';
import { useUpdateEnquiry } from './useUpdateEnquiry.mock';
import { useUpdateFinancialAnalysis } from './useUpdateFinancialAnalysis.mock';
import { useUpdateIncome } from './useUpdateIncome.mock';
import { useUpdatePolicy } from './useUpdatePolicy.mock';
import { useUpdatePurchaseAsset } from './useUpdatePurchaseAsset.mock';
import { useUserConnectors } from './useUserConnectors.mock';
import { useValidatePrivacyAndCreditGuide } from './useValidatePrivacyAndCreditGuide.mock';
import { useYTDPayCalculator } from './useYTDPayCalculator.mock';

export const handlers = [
  ...useSubmitApiStatus,
  ...useGetLenderSubmission,
  ...useGetSubmissionAcknowledgements,
  ...useCreateSubmissionAcknowledgements,
  ...useApplication,
  ...useGetPayoutDetails,
  ...useGetLenderSubmissionNotes,
  ...useCurrentUser,
  ...usePreferencesAndPriorities,
  ...useApplicants,
  ...usePerson,
  ...usePersonAddresses,
  ...useAddSpv,
  ...useCopyableAddresses,
  ...useGetLenderSubmissions,
  ...useCopyableAddressHistories,
  ...useIncomes,
  ...useIncome,
  ...useBrokerHub,
  ...useGetFinancialScorecardCalculator,
  ...useEditFinancialScorecardCalculator,
  ...useGetBusinessesAttached,
  ...useBusiness,
  ...useGetBankStatements,
  ...useGetBidDetails,
  ...useLenders,
  ...useSuggestedTarget,
  ...useDownloadBrokerageAndOriginationFeeInvoice,
  ...useIndividualDetails,
  ...useGetFinancialAnalysis,
  ...useGetLenderFlow,
  ...useGetPrivacyAndCreditGuideRecipients,
  ...useEquifax,
  ...useGlassGuide,
  ...useGetQuoteTemplates,
  ...useUserConnectors,
  ...useSimpleKYC,
  ...useCustomer,
  ...useAccessibleUsers,
  ...useAbnSearch,
  ...useBASCalculator,
  ...useServiceabilityCalculator,
  ...useYTDPayCalculator,
  ...useReferences,
  ...useMonthlyLivingExpenses,
  ...useEditMonthlyLivingExpenses,
  ...useAccommodationExpenses,
  ...useAssetsAndLiabilities,
  ...usePeople,
  ...useAccessibleGroups,
  ...useCreateCreditPaperApplication,
  ...useEnquiry,
  ...useUpdateFinancialAnalysis,
  ...useUpdateEnquiry,
  ...useCommercialLenders,
  ...useCommercialEntities,
  ...usePrimaryEntity,
  ...useAddPrimaryBorrower,
  ...useRoleTree,
  ...useSendFactFind,
  ...useSendPrivacyAndCreditGuide,
  ...usePaginatedBusinessesCalculator,
  ...usePaginatedPeopleCalculator,
  ...useNode,
  ...useAddressAutocomplete,
  ...useGetTheme,
  ...useGetLoanSpecificDetails,
  ...useGetServicingDetails,
  ...useGetSecurities,
  ...useApplicationQuotes,
  ...useCreditPapers,
  ...useGetIndividualBusinessDetails,
  ...useStructure,
  ...useGetApplicationType,
  ...useChangeApplicationType,
  ...useGetOwnedReferralHub,
  ...useGetReferralHubs,
  ...useGetRoleTreeBusinesses,
  ...useGetReferralHubAgreement,
  ...useGetReferralHubAgreements,
  ...useGetOwnedReferralHubAgreement,
  ...useTerminateAgreement,
  ...useSubmitCoPilotApplication,
  ...useCreateApplicationQuote,
  ...useGetAmortisationCalculator,
  ...useGetApplicationQuote,
  ...useToggleApplicationLocked,
  ...useValidatePrivacyAndCreditGuide,
  ...useExecuteReferralHubAgreement,
  ...useCommercialScenarios,
  ...useCommercialScenariosAvailableSecuritiesOwners,
  ...useCommercialScenariosAvailableScorecards,
  ...useCommercialScenariosAvailableBusinesses,
  ...useCommercialScenariosSecurities,
  ...useCommercialScenariosEntities,
  ...useCommercialScenariosFacilites,
  ...useUpdateIncome,
  ...useCommercialScenariosFacilityCalculatiuons,
  ...useCalculateDebtServicing,
  ...useFormulas,
  ...useGetCalculator,
  ...useGetCpddDetails,
  ...useFinancialScorecard,
  ...useIncome,
  ...useDownloadBusinessStatementOfPosition,
  ...useDownloadPersonStatementOfPosition,
  ...useCreditPaper,
  ...useUpdateCreditPaper,
  ...useCreditPaperGroupUsers,
  ...usePaginatedScenarios,
  ...useDownloadBusinessStatementOfPosition,
  ...useDownloadPersonStatementOfPosition,
  ...useCreditPaper,
  ...useUpdateCreditPaper,
  ...useCreditPaperGroupUsers,
  ...usePaginatedScenarios,
  ...useGetReferralStatistics,
  ...useGetReferrals,
  ...useLoanPayoutDetails,
  ...useCreateCoPilotApplication,
  ...useGetBrokerAcknowledgementRecipients,
  ...useGenerateBrokerAcknowledgement,
  ...useGetCalculatorApplicants,
  ...useStatementOfPosition,
  ...useGetBidSecondaryLender,
  ...useStatementOfPositionPrefillPersonAssetsLiabilities,
  ...useGetReferral,
  ...useAddPolicy,
  ...useUpdatePolicy,
  ...useGetPolicy,
  ...useDeletePolicy,
  ...useAddPurchaseAsset,
  ...useUpdatePurchaseAsset,
  ...useGetPurchaseAsset,
  ...useDeletePurchaseAsset,
  ...useUpdateBidDetails,
  ...useSendBid,
  ...useGetUnmappedLiabilities,
  ...useGetLoanCalculator,
  ...useSaveLoanCalculator,
  ...useCreateLoanCalculator,
  ...useGetQuotes,
];
