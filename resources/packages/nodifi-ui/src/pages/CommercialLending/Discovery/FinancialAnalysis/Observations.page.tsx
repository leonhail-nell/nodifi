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

export const Observations = () => {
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
          {
            application,
            calculator,
            data,
          },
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
    setCurrentTab('observations');
  }, [setCurrentTab]);

  return (
    <PageContainer size={'md'} disableGutters={false}>
      <PageHeader>
        <PageTitle title={'Observations'} />
      </PageHeader>

      <PageContent>
        <Stack spacing={2}>
          <Stack spacing={2}>
            <Typography>
              Record your key observations about the client's business. What have you observed around:
            </Typography>

            <Box component="ul">
              <Stack spacing={1} direction={'row'}>
                <span>&bull;</span>
                <Typography component="li">Profitability margins, growth, trends etc</Typography>
              </Stack>

              <Stack spacing={1} direction={'row'}>
                <span>&bull;</span>
                <Typography component="li">
                  Cash flow driver changes and underlying cash flow performance of the business
                </Typography>
              </Stack>

              <Stack spacing={1} direction={'row'}>
                <span>&bull;</span>
                <Typography component="li">Level of equity and debt utilised to run the business operation</Typography>
              </Stack>

              <Stack spacing={1} direction={'row'}>
                <span>&bull;</span>
                <Typography component="li">
                  Include modelling around the changes to the 7 cash flow drivers and impact to Net Cash Flow and
                  Operating Profit
                </Typography>
              </Stack>

              <Stack spacing={1} direction={'row'}>
                <span>&bull;</span>
                <Typography component="li">Other</Typography>
              </Stack>
            </Box>
          </Stack>

          <Controller
            control={control}
            name={'observations'}
            render={({ field }) => (
              <TextEditorField
                {...field}
                editable={true}
                sx={(theme) => ({
                  minHeight: theme.spacing(50),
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
