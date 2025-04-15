import { Box, Stack, Typography } from '@mui/material';
import { Dispatch, SetStateAction, useCallback, useEffect, useMemo } from 'react';
import { Controller, useFormContext } from 'react-hook-form';
import { useOutletContext, useParams } from 'react-router-dom';
import {
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  TextEditorField,
} from '../../../../components';
import { useBusiness, useNode, useRoleTree, useUpdateFinancialAnalysis } from '../../../../hooks';
import { useNotifications } from '../../../../providers';
import { EditFinancialAnalysisSchemaType } from '../../../../schemas';

export const IndustryAnalysis = () => {
  const { mutate: updateFinancialAnalysis, isLoading: updateFinancialAnalysisIsLoading } = useUpdateFinancialAnalysis();
  const { application, node: nodeId } = useParams();
  const roleTree = useRoleTree(application);
  const node = useNode(application, nodeId);
  const business = useBusiness(application, node.data?.entity.id);
  const notification = useNotifications();
  const calculator = useMemo(
    () => business.data?.financialScorecardId ?? roleTree?.data?.financialScorecardId,
    [business.data?.financialScorecardId, roleTree?.data?.financialScorecardId]
  );

  const [setCurrentTab] = useOutletContext<[Dispatch<SetStateAction<string | false>>]>();
  const { control, handleSubmit } = useFormContext<EditFinancialAnalysisSchemaType>();

  const handleSave = useCallback(() => {
    handleSubmit(
      (data) =>
        updateFinancialAnalysis(
          { application, calculator, data },
          {
            onSuccess: () =>
              notification.addNotification({
                title: 'Successfully Saved',
                severity: 'success',
              }),
            onError: () =>
              notification.addNotification({
                title: 'Failed to update financial analysis',
                severity: 'error',
              }),
          }
        ),
      (errors) => console.error('Form errors: ', errors)
    )();
  }, [application, calculator, handleSubmit, notification, updateFinancialAnalysis]);

  useEffect(() => {
    setCurrentTab('industry-analysis');
  }, [setCurrentTab]);

  return (
    <PageContainer size={'md'} disableGutters={false}>
      <PageHeader>
        <PageTitle title={'Industry Analysis'} />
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
          buttonProps: {
            loading: updateFinancialAnalysisIsLoading,
          },
        }}
      />
    </PageContainer>
  );
};
