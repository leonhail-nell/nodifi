import { CreateCoPilotForm, PageContainer, PageContent, PageHeader, PageTitleWithIcon } from '@/components';
import { useCreateCoPilotApplication } from '@/hooks';
import { useNotifications } from '@/providers';
import {
  CreateCoPilotApplicationSchemaType,
  createCoPilotApplicationSchema,
} from '@/schemas/CreateCoPilotApplication.schema';
import { zodResolver } from '@hookform/resolvers/zod';
import ForwardToInboxOutlined from '@mui/icons-material/ForwardToInboxOutlined';
import { Typography } from '@mui/material';
import { useCallback } from 'react';
import { useForm } from 'react-hook-form';
import { useNavigate } from 'react-router-dom';

export const CreateCoPilot = () => {
  const { addNotification } = useNotifications();
  const navigate = useNavigate();
  const createCoPilot = useCreateCoPilotApplication();

  const methods = useForm<CreateCoPilotApplicationSchemaType>({
    defaultValues: {
      applicantType: undefined,
      loanType: undefined,
    },
    resolver: zodResolver(createCoPilotApplicationSchema),
    mode: 'onBlur',
  });

  const { control, handleSubmit } = methods;

  const handleCreateCoPilot = useCallback(() => {
    handleSubmit(
      (data) => {
        createCoPilot.mutate(data, {
          onSuccess: (data) => navigate(`/v2/applications/${data.applicationGuid}`),
          onError: () =>
            addNotification({
              title: 'Failed to create co-pilot application',
              severity: 'error',
            }),
        });
      },
      (errors) => console.error('Form errors: ', errors)
    )();
  }, [handleSubmit, createCoPilot, navigate, addNotification]);

  return (
    <PageContainer size={'sm'} disableGutters={false}>
      <PageHeader>
        <PageTitleWithIcon title={'New Co-Pilot Application'} icon={ForwardToInboxOutlined} />
        <Typography color={'text.secondary'}>Setup a new co-pilot application for business use only.</Typography>
      </PageHeader>
      <PageContent spacing={1}>
        <CreateCoPilotForm control={control} onCreate={handleCreateCoPilot} />
      </PageContent>
    </PageContainer>
  );
};
