import { zodResolver } from '@hookform/resolvers/zod';
import { Box, Typography } from '@mui/material';
import { applications as paths } from '@nodifi/paths/shared/applications.paths';
import {
  ContentLoader,
  CreditPaperContentDefaults,
  CreditPaperContentForm,
  CreditPaperContentSchemaType,
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  UnsavedChangesDialog,
  creditPaperContentSchema,
  useCreditPaper,
  useGetTheme,
  useNotifications,
  useRoleTree,
  useUpdateCreditPaper,
} from '@nodifi/ui';
import { ReactElement, useCallback } from 'react';
import { FormProvider, useForm } from 'react-hook-form';
import { useNavigate, useParams } from 'react-router';

const CreditPaperContent = (): ReactElement => {
  const navigate = useNavigate();
  const { application, creditPaper } = useParams();
  const { data: themeData, isLoading: themeDataLoading } = useGetTheme(true);
  const { data: roleTreeData, isLoading: roleTreeDataLoading } = useRoleTree(application);
  const { data: creditPaperData, isLoading: creditPaperIsLoading } = useCreditPaper(application, creditPaper, {
    throwOnError: true,
  });
  const { mutate: updateCreditPaper, isPending: isUpdatingCreditPaper } = useUpdateCreditPaper();
  const { addNotification } = useNotifications();

  const methods = useForm<CreditPaperContentSchemaType>({
    resolver: zodResolver(creditPaperContentSchema),
    defaultValues: CreditPaperContentDefaults,
    mode: 'onBlur',
    ...(creditPaperData && {
      values: {
        ...creditPaperData,
        coverPage: {
          ...creditPaperData.coverPage,
          title: creditPaperData.coverPage.title || 'Finance Submission',
          subtitle: creditPaperData.coverPage.subtitle || `Prepared for ${roleTreeData?.structures[0]?.entity.name}`,
          documentColour: creditPaperData.coverPage.documentColour || themeData?.primaryColour || '#000000',
        },
      },
    }),
  });

  const { handleSubmit } = methods;

  const handleSave = useCallback(() => {
    handleSubmit(
      (data) => {
        updateCreditPaper(
          { application, creditPaper, data },
          {
            onSuccess: () => {
              addNotification({
                title: 'Credit paper content saved',
                severity: 'success',
              });

              return navigate(paths.applications.application.commercial.creditPapers.href(application));
            },
            onError: () => addNotification({ title: 'Failed to save credit paper content', severity: 'error' }),
          }
        );
      },
      (errors) => console.error('Form errors: ', errors)
    )();
  }, [application, creditPaper, updateCreditPaper, addNotification, navigate, handleSubmit]);

  if (creditPaperIsLoading || themeDataLoading || roleTreeDataLoading) {
    return <ContentLoader isLoading />;
  }

  return (
    <>
      <UnsavedChangesDialog shouldBlock={false} onNavigate={handleSave} />
      <PageContainer size={'xl'} disableGutters={false}>
        <PageHeader>
          <PageTitle
            title={'Content'}
            subtitle={
              <Typography variant={'body1'} sx={{ paddingTop: 2 }}>
                Customise the content to be included in the credit paper, you can add your own blocks of content or use
                the guided wizard to quickly populate the document.
              </Typography>
            }
          />
        </PageHeader>

        <PageContent>
          <Box sx={{ paddingBottom: 2 }}>
            <Typography variant={'h3'}>Document Setup</Typography>
          </Box>

          <FormProvider {...methods}>
            <CreditPaperContentForm
              creditPaperData={creditPaperData}
              themeData={themeData}
              roleTreeData={roleTreeData}
            />
          </FormProvider>
        </PageContent>

        <PageActions
          primaryAction={{
            text: 'Generate PDF',
            onClick: () =>
              navigate(
                paths.applications.application.commercial.creditPapers.creditPaper.export.href(application, creditPaper)
              ),
            buttonProps: {
              loading: isUpdatingCreditPaper,
            },
          }}
        />
      </PageContainer>
    </>
  );
};

export default CreditPaperContent;
