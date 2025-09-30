import { zodResolver } from '@hookform/resolvers/zod';
import ForwardToInboxOutlined from '@mui/icons-material/ForwardToInboxOutlined';
import { Typography } from '@mui/material';
import { useCallback } from 'react';
import { useForm } from 'react-hook-form';
import { useNavigate } from 'react-router-dom';
import { CreateCoPilotForm, PageContainer, PageContent, PageHeader, PageTitleWithIcon } from '../../../../components';
import { ApplicationLayoutEvent } from '../../../../constants';
import { useCreateCoPilotApplication } from '../../../../hooks';
import { useNotifications } from '../../../../providers';
import {
  createCoPilotApplicationSchema,
  CreateCoPilotApplicationSchemaType,
} from '../../../../schemas/CreateCoPilotApplication.schema';

export const CreateCoPilot = () => {
  const { addNotification } = useNotifications();
  const navigate = useNavigate();
  const { mutate: createCoPilot, isLoading } = useCreateCoPilotApplication();

  const methods = useForm<CreateCoPilotApplicationSchemaType>({
    defaultValues: {
      applicantType: undefined,
      productType: undefined,
      firstName: '',
      lastName: '',
      legalEntityName: '',
    },
    resolver: zodResolver(createCoPilotApplicationSchema),
    mode: 'onBlur',
  });

  const { control, handleSubmit, register } = methods;

  const handleCreateCoPilot = useCallback(() => {
    handleSubmit(
      (data) => {
        createCoPilot(data, {
          onSuccess: (data) => {
            dispatchEvent(new Event(ApplicationLayoutEvent.HideNavigation));
            navigate(`/v2/applications/${data.applicationGuid}`);
          },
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
        <CreateCoPilotForm control={control} onCreate={handleCreateCoPilot} isLoading={isLoading} register={register} />
      </PageContent>
    </PageContainer>
  );
};
