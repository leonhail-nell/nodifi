import {
  AddIncomeForm,
  AddPAYGForm,
  AddRentalIncomeForm,
  AddSelfEmployedForm,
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
import { EditIncomeFormSchemaType, editIncomeFormSchema } from '@/schemas';
import { NodifiEnumKindsIncome, NodifiEnumValuesIncomeSituation } from '@/types/enums';
import { zodResolver } from '@hookform/resolvers/zod';
import { t } from 'i18next';
import { useCallback, useMemo } from 'react';
import { FormProvider, useForm } from 'react-hook-form';
import { useNavigate, useParams } from 'react-router-dom';

export const AddIncome = () => {
  const { application, person } = useParams();
  const { data } = useApplicant(application, person, { useErrorBoundary: true });
  const { mutate: createIncome } = useCreateIncome();
  const { addNotification } = useNotifications();
  const navigate = useNavigate();
  const { data: applicants } = useApplicants(application, { useErrorBoundary: true });

  const methods = useForm<EditIncomeFormSchemaType>({
    resolver: zodResolver(editIncomeFormSchema),
    defaultValues: {
      kind: '',
      situation: NodifiEnumValuesIncomeSituation.Current,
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
        natureOfBusiness: '',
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
        baseSalary: {
          netStandardPay: '',
          incomePeriod: null,
          grossAnnualIncome: '',
        },
        additionalPackageElements: {
          overtimePay: '',
          bonus: '',
          commission: '',
          workAllowance: '',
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
        assignedTo: [person],
        assetValue: '',
        ownedOutright: null,
        liabilityDetails: [],
      },
      incomeSplit: {
        splitRentalIncome: null,
        primaryPerson: {
          amount: '',
          percentage: '',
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

  const title = useMemo(() => {
    return kind ? `Add ${t(`kinds:${kind}`)} Income` : `Add Income`;
  }, [kind]);

  const handleSave = useCallback(() => {
    if (!application || !person) return;

    handleSubmit(
      (data) => {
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
      },
      (errors) => console.warn('Form errors:', errors)
    )();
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
              <IncomeFormMapper kind={kind} applicants={applicants} />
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

export const IncomeFormMapper = ({
  kind,
  applicants = [],
}: {
  kind: string;
  applicants?: App.ApplicationForms.RoleTree.Data.Responses.NodeData[];
}) => {
  switch (kind) {
    case NodifiEnumKindsIncome.SelfEmployed:
      return <AddSelfEmployedForm situation={NodifiEnumValuesIncomeSituation.Current} />;
    case NodifiEnumKindsIncome.PAYGEmployment:
      return <AddPAYGForm situation={NodifiEnumValuesIncomeSituation.Current} />;
    case NodifiEnumKindsIncome.RentalIncome:
      return <AddRentalIncomeForm applicants={applicants} />;
    default:
      return <AddIncomeForm kind={kind} applicants={applicants} />;
  }
};
