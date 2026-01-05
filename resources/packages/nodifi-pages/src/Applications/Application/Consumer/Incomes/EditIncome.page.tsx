import { zodResolver } from '@hookform/resolvers/zod';
import DeleteOutlined from '@mui/icons-material/DeleteOutlined';
import { Typography } from '@mui/material';
import { t } from '@nodifi/i18n';
import { applications as paths } from '@nodifi/paths/shared/applications.paths';
import { NodifiEnumValuesIncomeSituation } from '@nodifi/types';
import {
  DeleteDialog,
  EditIncomeContent,
  EditIncomeFormDefaults,
  EditIncomeFormSchemaType,
  Modal,
  NavigationBack,
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  editIncomeFormSchema,
  useApplicant,
  useApplicationType,
  useDeleteIncome,
  useIncome,
  useIncomes,
  useModal,
  useNotifications,
  useUpdateIncome,
} from '@nodifi/ui';
import { useCallback, useMemo } from 'react';
import { FormProvider, useForm } from 'react-hook-form';
import { useMatch, useNavigate, useParams } from 'react-router';

const EditIncome = () => {
  const { application, structure, node, person, income: incomeId } = useParams();
  const { isCommercial, isBusiness, isIndividualForBusiness } = useApplicationType();
  const isGuarantorRoutes = useMatch('/v2/applications/:application/individual/guarantor/*');
  const { data } = useApplicant(application, person, { throwOnError: true });
  const { isCommercial: isCommercialLending } = useApplicationType();
  const { data: income, isSuccess, isFetching } = useIncome(application, person, incomeId, { throwOnError: true });
  const { data: applicantIncomes } = useIncomes(application, person, { throwOnError: true });
  const { mutate: updateIncome, isPending: updateIncomeIsLoading } = useUpdateIncome();
  const { mutate: deleteIncome } = useDeleteIncome();
  const { addNotification } = useNotifications();
  const navigate = useNavigate();
  const [open, close, isOpen] = useModal(Modal.DeleteDialog);

  const methods = useForm<EditIncomeFormSchemaType>({
    resolver: zodResolver(editIncomeFormSchema),
    defaultValues: EditIncomeFormDefaults,
    ...(isSuccess && { values: income }),
    mode: 'onBlur',
  });
  const { watch, handleSubmit, control } = methods;

  const kind = watch('kind');
  const situation = watch('situation');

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
          incomeId !== data.id && data.situation === NodifiEnumValuesIncomeSituation.Current
      ).length > 0,
    [data?.currentIncomes, incomeId, situation]
  );

  const { back, create } = useMemo(() => {
    if (isCommercial) {
      return {
        back: paths.applications.application.commercial.discovery.roleTree.structure.node.income.href(
          application,
          structure,
          node
        ),
        create: paths.applications.application.commercial.discovery.roleTree.structure.node.income.person.create.href(
          application,
          structure,
          node,
          person
        ),
      };
    }

    if (isBusiness) {
      return {
        back: paths.applications.application.business.entityStructure.roleTree.structure.node.income.href(
          application,
          structure,
          node
        ),
        create:
          paths.applications.application.business.entityStructure.roleTree.structure.node.income.person.create.href(
            application,
            structure,
            node,
            person
          ),
      };
    }

    if (isIndividualForBusiness && isGuarantorRoutes) {
      return {
        back: paths.applications.application.individual.guarantor.roleTree.structure.node.income.href(
          application,
          structure,
          node
        ),
        create: paths.applications.application.individual.guarantor.roleTree.structure.node.income.person.create.href(
          application,
          structure,
          node,
          person
        ),
      };
    }

    return {
      back: paths.applications.application.individual.income.href(application),
      create: paths.applications.application.individual.income.person.create.href(application, person),
    };
  }, [application, structure, node, isCommercial, isBusiness, isGuarantorRoutes, isIndividualForBusiness, person]);

  const handleSave = useCallback(
    ({ resetForm }: { resetForm: boolean }) => {
      if (!application || !person || !incomeId) return;

      handleSubmit(
        (data) => {
          updateIncome(
            { application, person, income: incomeId, data },
            {
              onSuccess: () => {
                addNotification({ title: 'Successfully income updated', severity: 'success' });

                if (resetForm) {
                  navigate(create);
                } else {
                  navigate(back);
                }
              },
              onError: () => {
                addNotification({ title: 'Failed to edit employment', severity: 'error' });
              },
            }
          );
        },
        (errors) => console.error('Form errors: ', errors)
      )();
    },
    [application, person, incomeId, handleSubmit, updateIncome, addNotification, navigate, create, back]
  );

  const handleDeleteIncome = useCallback(() => {
    if (!application || !person || !incomeId) return;

    deleteIncome(
      { application, person, income: incomeId },
      {
        onSuccess: () => {
          close();
          navigate(back);
        },
        onError: () => {
          addNotification({ title: 'Failed to delete income', severity: 'error' });
        },
      }
    );
  }, [addNotification, application, close, deleteIncome, incomeId, navigate, person, back]);

  return (
    <PageContainer size={'xl'} disableGutters={false}>
      <PageHeader>
        <PageTitle
          startAdornment={<NavigationBack to={back} />}
          title={title}
          subtitle={
            <Typography variant={'h3'} color={'text.secondary'} sx={{ textTransform: 'capitalize' }}>
              {applicantIncomes?.name}
            </Typography>
          }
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
          onClick: () => handleSave({ resetForm: false }),
          buttonProps: {
            loading: updateIncomeIsLoading,
          },
        }}
        secondaryAction={{
          text: 'Cancel',
          onClick: () => navigate(back),
        }}
        tertiaryAction={{
          text: 'Delete',
          buttonProps: { variant: 'text', color: 'error', startIcon: <DeleteOutlined /> },
          onClick: open,
        }}
        {...(!isCommercialLending && {
          quaternaryAction: {
            text: 'Save & New',
            onClick: () => handleSave({ resetForm: true }),
            buttonProps: { loading: updateIncomeIsLoading },
          },
        })}
      />
    </PageContainer>
  );
};

export default EditIncome;
