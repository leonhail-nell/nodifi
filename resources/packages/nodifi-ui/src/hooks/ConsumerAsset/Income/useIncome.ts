import { useQuery } from '@tanstack/react-query';
import { useHttpClientContext } from '../../../providers';
import { EditIncomeFormSchemaType, IndividualIncomeRentalAssetDetailsFormSchemaType } from '../../../schemas';

const transformResponse = (
  data: App.ApplicationForms.Incomes.Data.Forms.IncomeForm.IncomeFormData
): EditIncomeFormSchemaType => {
  return {
    kind: data.kind,
    situation: data.situation,
    individualIncomeDetails: {
      incomeAmount: data.individualIncomeDetails.incomeAmount?.value || '',
      incomePeriod: data.individualIncomeDetails.incomePeriod,
      noIncomeReason: data.individualIncomeDetails.noIncomeReason,
      additionalComments: data.individualIncomeDetails.additionalComments,
      otherBenefitDescription: data.individualIncomeDetails.otherBenefitDescription,
    },
    individualIncome: {
      startDate: data.individualIncome.startDate ? new Date(data.individualIncome.startDate) : null,
      endDate: data.individualIncome.endDate ? new Date(data.individualIncome.endDate) : null,
      onProbation: data.individualIncome.onProbation,
      employmentStatus: data.individualIncome.employmentStatus,
      jobTitle: data.individualIncome.jobTitle,
    },
    individualIncomeBusinessDetails: {
      businessName: data.individualIncomeBusinessDetails.businessName,
      natureOfBusiness: data.individualIncomeBusinessDetails.natureOfBusiness,
      abn: data.individualIncomeBusinessDetails.abn,
      gstRegistered: data.individualIncomeBusinessDetails.gstRegistered,
      gstDateRegistered: data.individualIncomeBusinessDetails.gstDateRegistered
        ? new Date(data.individualIncomeBusinessDetails.gstDateRegistered)
        : null,
      address: {
        placeId: '',
        streetNumber: data.individualIncomeBusinessDetails.address.streetNumber,
        streetName: data.individualIncomeBusinessDetails.address.streetName,
        streetType: data.individualIncomeBusinessDetails.address.streetType,
        suburb: data.individualIncomeBusinessDetails.address.suburb,
        state: data.individualIncomeBusinessDetails.address.state,
        postcode: data.individualIncomeBusinessDetails.address.postcode,
        fullAddress: data.individualIncomeBusinessDetails.address.fullAddress,
      },
    },
    individualIncomeEmployerDetails: {
      employerName: data.individualIncomeEmployerDetails.employerName,
      abn: data.individualIncomeEmployerDetails.abn,
      natureOfBusiness: data.individualIncomeEmployerDetails.natureOfBusiness,
      address: {
        streetNumber: data.individualIncomeEmployerDetails.address.streetNumber,
        streetName: data.individualIncomeEmployerDetails.address.streetName,
        streetType: data.individualIncomeEmployerDetails.address.streetType,
        suburb: data.individualIncomeEmployerDetails.address.suburb,
        state: data.individualIncomeEmployerDetails.address.state,
        postcode: data.individualIncomeEmployerDetails.address.postcode,
        fullAddress: data.individualIncomeEmployerDetails.address.fullAddress,
      },
      contactPerson: {
        name: data.individualIncomeEmployerDetails.contactPerson.name,
        landline: data.individualIncomeEmployerDetails.contactPerson.landline,
        directMobile: data.individualIncomeEmployerDetails.contactPerson.directMobile,
      },
      baseSalary: {
        netStandardPay: data.individualIncomeBaseSalary.netStandardPay?.value || '',
        incomePeriod: data.individualIncomeBaseSalary.incomePeriod,
        grossAnnualIncome: data.individualIncomeBaseSalary.grossAnnualIncome?.value || '',
      },
      additionalPackageElements: {
        overtimePay: data.individualIncomeAdditionalPackage.overtimePay?.value || '',
        bonus: data.individualIncomeAdditionalPackage.bonus?.value || '',
        commission: data.individualIncomeAdditionalPackage.commission?.value || '',
        workAllowance: data.individualIncomeAdditionalPackage.workAllowance?.value || '',
      },
    },
    individualIncomeBaseSalary: {
      netStandardPay: data.individualIncomeBaseSalary.netStandardPay?.value || '',
      incomePeriod: data.individualIncomeBaseSalary.incomePeriod,
      grossAnnualIncome: data.individualIncomeBaseSalary.grossAnnualIncome?.value || '',
      netMonthlyAmount: data.individualIncomeBaseSalary.netMonthlyAmount?.value || '',
    },
    individualIncomeAdditionalPackage: {
      overtimePay: data.individualIncomeAdditionalPackage.overtimePay?.value || '',
      bonus: data.individualIncomeAdditionalPackage.bonus?.value || '',
      commission: data.individualIncomeAdditionalPackage.commission?.value || '',
      workAllowance: data.individualIncomeAdditionalPackage.workAllowance?.value || '',
    },
    propertyAddress: {
      placeId: undefined,
      streetNumber: data.propertyAddress.streetNumber,
      streetName: data.propertyAddress.streetName,
      streetType: data.propertyAddress.streetType,
      suburb: data.propertyAddress.suburb,
      state: data.propertyAddress.state,
      postcode: data.propertyAddress.postcode,
      fullAddress: data.propertyAddress.fullAddress,
    },
    individualIncomeRentalAssetDetails: {
      assignedTo: data.individualIncomeRentalAssetDetails.assignedTo,
      assetValue: data.individualIncomeRentalAssetDetails.assetValue?.value || '',
      ownedOutright: data.individualIncomeRentalAssetDetails.ownedOutright,
      // This needs to be cast as the filter doesn't narrow the type when we exclude null kind's
      liabilityDetails: data.individualIncomeRentalAssetDetails.liabilityDetails
        .map((liabilityDetails) => ({
          ...liabilityDetails,
          amountOwing: liabilityDetails.amountOwing?.value || '',
          amountFinanced: liabilityDetails.amountFinanced?.value || '',
          paymentAmount: liabilityDetails.paymentAmount?.value || '',
        }))
        .filter(
          (liabilityDetails) => liabilityDetails.kind !== null
        ) as IndividualIncomeRentalAssetDetailsFormSchemaType['individualIncomeRentalAssetDetails']['liabilityDetails'],
    },
    incomeSplit: {
      splitRentalIncome: data.incomeSplit.splitRentalIncome,
      primaryPerson: {
        amount: data.incomeSplit.primaryPerson.amount?.value || '',
        percentage: String(data.incomeSplit.primaryPerson.percentage),
      },
    },
  };
};

export const useIncome = (
  application?: string,
  person?: string,
  income?: string,
  options?: { useErrorBoundary: boolean }
) => {
  const { client } = useHttpClientContext();

  return useQuery({
    queryKey: ['applications', application, 'forms', 'incomes', 'people', person, 'incomes', income],
    queryFn: (): Promise<App.ApplicationForms.Incomes.Data.Forms.IncomeForm.IncomeFormData> =>
      client.get(`applications/${application}/forms/incomes/people/${person}/incomes/${income}`),
    enabled: !!application && !!person && !!income,
    select: transformResponse,
    ...options,
  });
};
