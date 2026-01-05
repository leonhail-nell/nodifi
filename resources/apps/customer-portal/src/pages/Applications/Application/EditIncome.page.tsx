import { NavigationBack } from '@/components/common/NavigationBack.component';
import { zodResolver } from '@hookform/resolvers/zod';
import DeleteOutlined from '@mui/icons-material/DeleteOutlined';
import { t } from '@nodifi/i18n';
import { customerPortalPaths as paths } from '@nodifi/paths/apps/customer-portal.paths';
import { NodifiEnumValuesIncomeSituation } from '@nodifi/types';
import {
  DeleteDialog,
  EditIncomeContent,
  editIncomeFormSchema,
  EditIncomeFormSchemaType,
  Modal,
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  useApplicant,
  useApplicationType,
  useDeleteIncome,
  useIncome,
  useIncomes,
  useModal,
  useNavigation,
  useNotifications,
  useUpdateIncome,
} from '@nodifi/ui';
import { useCallback, useMemo } from 'react';
import { FormProvider, useForm, useWatch } from 'react-hook-form';
import { useNavigate, useParams } from 'react-router';

const EditIncome = () => {
  const { application, structure, node, person, income } = useParams();
  const { isBusiness, isIndividualForBusiness } = useApplicationType();
  const { data } = useApplicant(application, person, { throwOnError: true });
  const { data: incomeData, isSuccess, isFetching } = useIncome(application, person, income, { throwOnError: true });
  const { data: applicantIncomes } = useIncomes(application, person, { throwOnError: true });
  const { mutate: updateIncome, isPending: updateIncomeIsLoading } = useUpdateIncome();
  const { mutate: deleteIncome } = useDeleteIncome();
  const { addNotification } = useNotifications();
  const navigate = useNavigate();
  const [open, close, isOpen] = useModal(Modal.DeleteDialog);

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
        assignedTo: [],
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
    ...(isSuccess && { values: incomeData }),
    mode: 'onBlur',
  });
  const { control, handleSubmit } = methods;

  const [kind, situation] = useWatch({ control, name: ['kind', 'situation'] });

  const navigateBack = useCallback(() => {
    if (!application || !person) {
      console.error('No application ID or person ID found');
      return;
    }
    if ((isBusiness || isIndividualForBusiness) && structure && node) {
      return navigate(
        isIndividualForBusiness
          ? paths.applications.application.individual.guarantor.roleTree.structure.node.income.person.href(
              application,
              structure,
              node,
              person
            )
          : paths.applications.application.business.entities.structure.node.income.person.href(
              application,
              structure,
              node,
              person
            )
      );
    }
    return navigate(paths.applications.application.individual.income.person.href(application, person));
  }, [application, isBusiness, isIndividualForBusiness, node, person, structure, navigate]);

  const { onBackNavigation, backNavigationLabel } = useNavigation({
    onNavigate: navigateBack,
    navigateLabel: 'Income Details',
  });

  const title = useMemo(() => {
    const kindName = t(`kinds:${kind}`);
    return situation === NodifiEnumValuesIncomeSituation.Previous ? `Edit ${kindName} History` : `Edit ${kindName}`;
  }, [kind, situation]);

  const showDuplicatePrimaryWarning = useMemo(
    () =>
      situation === NodifiEnumValuesIncomeSituation.Current &&
      data?.currentIncomes &&
      data?.currentIncomes.filter(
        (data: App.ApplicationForms.Incomes.Data.Responses.IncomeData) =>
          income !== data.id && data.situation === NodifiEnumValuesIncomeSituation.Current
      ).length > 0,
    [data?.currentIncomes, income, situation]
  );

  const handleSave = useCallback(() => {
    if (!application || !person || !income) return;

    handleSubmit(
      (data) => {
        updateIncome(
          { application, person, income, data },
          {
            onSuccess: () => {
              addNotification({ title: 'Successfully income updated', severity: 'success' });
              navigateBack();
            },
            onError: () => {
              addNotification({ title: 'Failed to edit employment', severity: 'error' });
            },
          }
        );
      },
      (errors) => console.error('Form errors: ', errors)
    )();
  }, [application, person, income, handleSubmit, updateIncome, addNotification, navigateBack]);

  const handleDeleteIncome = useCallback(() => {
    if (!application || !person || !income) return;

    deleteIncome(
      { application, person, income },
      {
        onSuccess: () => {
          close();
          navigateBack();
        },
        onError: () => {
          addNotification({ title: 'Failed to delete income', severity: 'error' });
        },
      }
    );
  }, [addNotification, application, close, deleteIncome, income, navigateBack, person]);

  if (!application || !person) {
    return null;
  }

  return (
    <PageContainer size={kind ? 'lg' : 'sm'} disableGutters={false}>
      <PageHeader>
        <PageTitle
          startAdornment={<NavigationBack label={backNavigationLabel} onClick={onBackNavigation} />}
          title={title}
          subtitle={applicantIncomes?.name}
        />
      </PageHeader>

      <PageContent isLoading={isFetching}>
        <FormProvider {...methods}>
          <EditIncomeContent
            control={control}
            applicantIncomes={applicantIncomes}
            showDuplicatePrimaryWarning={showDuplicatePrimaryWarning}
          />
        </FormProvider>
      </PageContent>

      <DeleteDialog
        onDelete={handleDeleteIncome}
        onClose={close}
        onCancel={close}
        open={isOpen}
        title={'Delete Income?'}
        description={`Are you sure you want to delete the income`}
      />

      <PageActions
        primaryAction={{
          text: 'Save',
          onClick: handleSave,
          buttonProps: {
            loading: updateIncomeIsLoading,
          },
        }}
        secondaryAction={{
          text: 'Cancel',
          onClick: navigateBack,
        }}
        tertiaryAction={{
          text: 'Delete',
          buttonProps: { variant: 'text', color: 'error', startIcon: <DeleteOutlined /> },
          onClick: open,
        }}
      />
    </PageContainer>
  );
};

export default EditIncome;
