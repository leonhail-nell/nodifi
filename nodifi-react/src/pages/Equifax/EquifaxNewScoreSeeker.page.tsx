import {
  EquifaxReportRequestDetails,
  EquifaxReportRequestDetailsSchema,
  EquifaxReportRunning,
  EquifaxReportsScoreSeekerOptions,
  EquifaxReportsScoreSeekerOptionsSchema,
  NavigationBack,
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
} from '@/components';
import { useCurrentUser, useEquifaxRunScoreSeeker } from '@/hooks';
import { EquifaxReportMethodEnum } from '@/types';
import {
  EquifaxEnumsFormRequestPermissionType,
  EquifaxEnumsFormRequestScoreSeekerReportType,
  EquifaxEnumsInterfaceScoreCard,
} from '@/types/enums';
import { zodResolver } from '@hookform/resolvers/zod';
import { useState } from 'react';
import { FormProvider, useForm } from 'react-hook-form';
import { useNavigate } from 'react-router-dom';
import { z } from 'zod';

const newScoreSeekerReportSchema = z.object({
  scoreSeekerOptions: EquifaxReportsScoreSeekerOptionsSchema,
  reportRequestDetails: EquifaxReportRequestDetailsSchema,
});

export const EquifaxNewScoreSeekerPage = () => {
  const [loading, setLoading] = useState(false);
  const navigate = useNavigate();
  const { data: currentUser } = useCurrentUser();

  const methods = useForm<EquifaxReportsScoreSeekerOptions & EquifaxReportRequestDetails>({
    resolver: zodResolver(newScoreSeekerReportSchema),
    defaultValues: {
      scoreSeekerOptions: {
        reportType: EquifaxEnumsFormRequestScoreSeekerReportType.WhatIf,
        accountType: 'AL',
        permissionType: EquifaxEnumsFormRequestPermissionType.ConsumerCommercial,
        scorecardIds: [
          EquifaxEnumsInterfaceScoreCard.OneScore,
          EquifaxEnumsInterfaceScoreCard.Comprehensive,
          EquifaxEnumsInterfaceScoreCard.Negative,
        ],
      },
      reportRequestDetails: {
        reportMethod: EquifaxReportMethodEnum.PersonalDetails,
        currentAddress: {
          placeId: undefined,
          streetNumber: '',
          streetName: '',
          streetType: '',
          suburb: '',
          state: '',
          postcode: '',
          fullAddress: undefined,
        },
        previousAddress: {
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
    },
    mode: 'onSubmit',
  });

  const { handleSubmit } = methods;

  const createEquifaxCreateScoreSeeker = useEquifaxRunScoreSeeker();

  const handleRunReport = async (values: EquifaxReportsScoreSeekerOptions & EquifaxReportRequestDetails) => {
    setLoading(true);
    const response = await createEquifaxCreateScoreSeeker.mutateAsync({
      ...values.scoreSeekerOptions,
      ...values.reportRequestDetails,
    });
    navigate(`/equifax/score-seeker/${response.id}`);
  };

  return (
    <PageContainer sx={{ height: 'calc(100vh - 250px)' }}>
      <PageHeader>
        <NavigationBack label="Equifax Reports" buttonProps={{ onClick: () => navigate(`/equifax`) }} />
        <PageTitle title={loading ? 'Score Seeker Report' : 'New Score Seeker Report'} />
      </PageHeader>
      {loading ? (
        <EquifaxReportRunning name={currentUser?.user.name} />
      ) : (
        <>
          <PageContent spacing={4}>
            <FormProvider {...methods}>
              <EquifaxReportsScoreSeekerOptions />
              <EquifaxReportRequestDetails isScoreseeker />
            </FormProvider>
          </PageContent>
          <PageActions
            primaryAction={{
              text: 'Run Report',
              onClick: () => handleSubmit(handleRunReport)(),
            }}
          />
        </>
      )}
    </PageContainer>
  );
};
