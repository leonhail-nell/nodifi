import { PageActions, PageContainer, PageContent, PageHeader, PageTitle, TextEditorField } from '@/components';
import { useBusiness, useNode, useUpdateFinancialAnalysis } from '@/hooks';
import { useNotifications } from '@/providers';
import { Box, Stack, Typography } from '@mui/material';
import { Dispatch, SetStateAction, useCallback, useEffect } from 'react';
import { Controller, useFormContext } from 'react-hook-form';
import { useNavigate, useOutletContext, useParams } from 'react-router-dom';
import { EditFinancialAnalysisSchemaType } from '../../../../components/Blocks/CommercialLending/Discovery/FinancialAnalysis/Profitability/EditFinancialAnalysis.schema';

export const IndustryAnalytics = () => {
  const { mutate: updateFinancialAnalysis } = useUpdateFinancialAnalysis();
  const { application, node: nodeId } = useParams();
  const node = useNode(application, nodeId);
  const business = useBusiness(application, node.data?.entity.id);
  const notification = useNotifications();
  const navigate = useNavigate();

  const [setCurrentTab] = useOutletContext<[Dispatch<SetStateAction<string | false>>]>();
  const { control, handleSubmit } = useFormContext<EditFinancialAnalysisSchemaType>();

  const handleSave = useCallback(() => {
    handleSubmit(
      (data) =>
        updateFinancialAnalysis(
          { application, calculator: business.data?.financialScorecardId, data },
          {
            onSuccess: () => navigate('../observations'),
            onError: () =>
              notification.addNotification({
                title: 'Failed to update financial analysis',
                severity: 'error',
              }),
          }
        ),
      // TODO: Remove after integration
      (errors) => console.log('Financial analysis, profitability', errors)
    )();
  }, [application, business, handleSubmit, navigate, notification, updateFinancialAnalysis]);

  useEffect(() => {
    setCurrentTab('industry-analytics');
  }, [setCurrentTab]);

  return (
    <PageContainer size={'md'} disableGutters={false}>
      <PageHeader>
        <PageTitle title={'Industry Analytics'} />
      </PageHeader>

      <PageContent>
        <Stack spacing={2}>
          <Stack spacing={2}>
            <Typography>The key insights of the customers' primary industry(ies) including:</Typography>

            <Box component="ul">
              <Stack spacing={1} direction={'row'}>
                <span>&bull;</span>
                <Typography component="li">Industry Definition</Typography>
              </Stack>

              <Stack spacing={1} direction={'row'}>
                <span>&bull;</span>
                <Typography component="li">Industry Overview</Typography>
              </Stack>

              <Stack spacing={1} direction={'row'}>
                <span>&bull;</span>
                <Typography component="li">Current Performance</Typography>
              </Stack>

              <Stack spacing={1} direction={'row'}>
                <span>&bull;</span>
                <Typography component="li">Revenue Growth</Typography>
              </Stack>

              <Stack spacing={1} direction={'row'}>
                <span>&bull;</span>
                <Typography component="li">Sector v Industry Costs</Typography>
              </Stack>

              <Stack spacing={1} direction={'row'}>
                <span>&bull;</span>
                <Typography component="li">Competitor Analysis</Typography>
              </Stack>
            </Box>

            <Typography>
              Information can be sourced from publicly available information, IBIS resources section of CLE for certain
              industries or information provided by the client.
            </Typography>
          </Stack>

          <Controller
            control={control}
            name={'industryAnalysis'}
            render={({ field }) => (
              <TextEditorField
                {...field}
                editable={true}
                sx={(theme) => ({
                  minHeight: theme.spacing(25),
                })}
              />
            )}
          />
        </Stack>
      </PageContent>

      <PageActions
        primaryAction={{
          text: 'Save',
          onClick: handleSave,
        }}
      />
    </PageContainer>
  );
};
