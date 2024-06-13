import {
  AddIncomeForm,
  IncomeTypeSelector,
  NavigationBack,
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
} from '@/components';
import { useApplicant, useApplicants, useCreateIncome } from '@/hooks';
import { useNotifications } from '@/providers';
import {
  addressFieldFormSchema,
  incomeSplitFormSchema,
  individualIncomeAdditionalPackageFormSchema,
  individualIncomeBaseSalaryFormSchema,
  individualIncomeBusinessDetailsFormSchema,
  individualIncomeDetailsFormSchema,
  individualIncomeEmployerDetailsFormSchema,
  individualIncomeOverviewFormSchema,
  individualIncomeRentalAssetDetailsFormSchema,
} from '@/schemas';
import { NodifiEnumValuesIncomeSituation, TypeOfNodifiEnumValuesIncomeSituation } from '@/types/enums';
import { zodResolver } from '@hookform/resolvers/zod';
import { t } from 'i18next';
import { useCallback, useMemo } from 'react';
import { FormProvider, useForm } from 'react-hook-form';
import { Location, useLocation, useNavigate, useParams } from 'react-router-dom';
import { z } from 'zod';

type AddIncomeLocationState =
  | { situation: Extract<TypeOfNodifiEnumValuesIncomeSituation, 'Current' | 'Previous'> }
  | undefined;

const editIncomeFormSchema = z
  .object({
    kind: z.string(),
    situation: z.enum([NodifiEnumValuesIncomeSituation.Current, NodifiEnumValuesIncomeSituation.Previous]),
  })
  .merge(individualIncomeDetailsFormSchema)
  .merge(individualIncomeOverviewFormSchema)
  .merge(individualIncomeEmployerDetailsFormSchema)
  .merge(individualIncomeBusinessDetailsFormSchema)
  .merge(incomeSplitFormSchema)
  .merge(individualIncomeBaseSalaryFormSchema)
  .merge(individualIncomeAdditionalPackageFormSchema)
  .merge(individualIncomeRentalAssetDetailsFormSchema)
  .merge(
    z.object({
      propertyAddress: addressFieldFormSchema,
    })
  );

export type EditIncomeFormSchemaType = z.infer<typeof editIncomeFormSchema>;

export const AddIncome = () => {
  const { application, person } = useParams();
  const { data } = useApplicant(application, person, { useErrorBoundary: true });
  const { state }: Location<AddIncomeLocationState> = useLocation();
  const { mutate: createIncome } = useCreateIncome();
  const { addNotification } = useNotifications();
  const navigate = useNavigate();
  const { data: applicants } = useApplicants(application, { useErrorBoundary: true });

  const methods = useForm<EditIncomeFormSchemaType>({
    resolver: zodResolver(editIncomeFormSchema),
    defaultValues: {
      kind: '',
      situation: state?.situation,
      individualIncomeDetails: {
        incomeAmount: '',
        incomePeriod: null,
        noIncomeReason: null,
        additionalComments: '',
        otherBenefitDescription: '',
      },
      individualIncome: {
        startDate: null,
        endDate: null,
        onProbation: null,
        employmentStatus: null,
        jobTitle: '',
      },
      individualIncomeBusinessDetails: {
        businessName: '',
        abn: '',
        gstRegistered: null,
        gstDateRegistered: null,
        address: {
          placeId: undefined,
          streetNumber: '',
          streetName: '',
          streetType: '',
          suburb: '',
          state: '',
          postcode: '',
          fullAddress: undefined,
        },
      },
      individualIncomeEmployerDetails: {
        employerName: '',
        abn: '',
        natureOfBusiness: '',
        address: {
          placeId: undefined,
          streetNumber: '',
          streetName: '',
          streetType: '',
          suburb: '',
          state: '',
          postcode: '',
          fullAddress: undefined,
        },
        contactPerson: {
          name: '',
          landline: '',
          directMobile: '',
        },
      },
      individualIncomeBaseSalary: {
        netStandardPay: '',
        incomePeriod: null,
        grossAnnualIncome: '',
        netMonthlyAmount: '',
      },
      individualIncomeAdditionalPackage: {
        overtimePay: '',
        bonus: '',
        commission: '',
        workAllowance: '',
      },
      propertyAddress: {
        placeId: undefined,
        streetNumber: '',
        streetName: '',
        streetType: '',
        suburb: '',
        state: '',
        postcode: '',
        fullAddress: undefined,
      },
      individualIncomeRentalAssetDetails: {
        assignedTo: [],
        assetValue: '',
        ownedOutright: null,
        liabilityDetails: {
          amountOwing: '',
          amountFinanced: '',
          financialInstitution: null,
          otherInstitution: null,
          toBePaidOut: null,
          paymentAmount: '',
          paymentFrequency: null,
        },
      },
    },
    mode: 'onBlur',
  });
  const { setValue, watch, handleSubmit } = methods;

  const handleSelect = useCallback(
    (selectedItem: { value: { kind: string } }) => {
      setValue('kind', selectedItem.value.kind);
    },
    [setValue]
  );

  const kind = watch('kind');
  const situation = watch('situation');

  const title = useMemo(() => {
    const kindName = t(`kinds:${kind}`);
    return situation === NodifiEnumValuesIncomeSituation.Current ? `Add ${kindName} Income` : `Add ${kindName} History`;
  }, [kind, situation]);

  const handleSave = useCallback(() => {
    if (!application || !person) return;

    handleSubmit((data) => {
      createIncome(
        { application, person, data },
        {
          onSuccess: () => {
            navigate('../');
          },
          onError: () => {
            addNotification({ title: 'Failed to add income', severity: 'error' });
          },
        }
      );
    });
  }, [addNotification, application, createIncome, handleSubmit, navigate, person]);

  return (
    <>
      <PageContainer size={kind ? 'lg' : 'sm'} disableGutters={false}>
        <PageHeader>
          <NavigationBack to={'../'} />

          <PageTitle title={title} subtitle={data?.name} subtitleProps={{ textTransform: 'capitalize' }}></PageTitle>
        </PageHeader>

        <PageContent>
          {!kind ? (
            <IncomeTypeSelector onSelected={handleSelect} />
          ) : (
            <FormProvider {...methods}>
              <AddIncomeForm kind={kind} situation={situation} applicants={applicants} />
            </FormProvider>
          )}
        </PageContent>

        {!!kind && (
          <PageActions
            primaryAction={{ text: 'Save', onClick: handleSave }}
            secondaryAction={{ text: 'Back', onClick: () => navigate('../') }}
          />
        )}
      </PageContainer>
    </>
  );
};
