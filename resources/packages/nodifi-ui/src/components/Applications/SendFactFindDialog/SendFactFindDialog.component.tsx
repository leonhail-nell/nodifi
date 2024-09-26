import { BaseDialog, FieldWrapper } from '@/components';
import { Modal } from '@/constants';
import { useModal, useSendFactFind } from '@/hooks';
import { useNotifications } from '@/providers';
import { SendFactFindSchemaType, sendFactFindSchema } from '@/schemas';
import { zodResolver } from '@hookform/resolvers/zod';
import { Alert, AlertTitle, Stack, TextField } from '@mui/material';
import { useCallback, useState } from 'react';
import { useForm } from 'react-hook-form';

export const SendFactFindDialog = ({ application }: { application?: string }) => {
  const [, close, isOpen] = useModal(Modal.SendFactFindDialog);
  const [hasError, setHasError] = useState<boolean>(false);
  const { addNotification } = useNotifications();

  const methods = useForm<SendFactFindSchemaType>({
    resolver: zodResolver(sendFactFindSchema),
    defaultValues: {
      firstName: '',
      lastName: '',
      email: '',
    },
    mode: 'onBlur',
  });

  const {
    register,
    handleSubmit,
    formState: { errors, isValid },
  } = methods;

  const { mutate: sendFactFind, isLoading: isSendingFactFind } = useSendFactFind();

  const handleSendFactFind = useCallback(async () => {
    handleSubmit((data) => {
      sendFactFind(
        {
          application,
          applicantForm: data,
        },
        {
          onSuccess: () => {
            addNotification({
              title: 'Sent fact find successfully!',
              severity: 'success',
            });
          },
          onError: () => {
            setHasError(true);
          },
        }
      );
    })();
  }, [addNotification, application, handleSubmit, sendFactFind]);

  const isSendButtonDisabled = useCallback(() => {
    return hasError || !isValid || isSendingFactFind;
  }, [hasError, isSendingFactFind, isValid]);

  return (
    <BaseDialog
      title={'Invite Applicant to Edit'}
      titleProps={{
        variant: 'h6',
      }}
      primaryAction={{
        text: 'Send',
        onClick: handleSendFactFind,
        buttonProps: {
          variant: 'text',
          color: 'primary',
          disabled: isSendButtonDisabled(),
          loading: isSendingFactFind,
        },
      }}
      secondaryAction={{
        text: 'Cancel',
        onClick: close,
        buttonProps: {
          variant: 'text',
          color: 'inherit',
        },
      }}
      open={isOpen}
      onClose={close}
      maxWidth={'md'}
    >
      <Stack spacing={1} paddingBlockEnd={2}>
        <FieldWrapper
          fieldId={'firstName'}
          label={'First Name'}
          error={!!errors.firstName}
          errorMessage={errors.firstName?.message}
          renderField={(error) => <TextField id={'firstName'} error={error} {...register('firstName')} />}
        />

        <FieldWrapper
          fieldId={'lastName'}
          label={'Last Name'}
          error={!!errors.lastName}
          errorMessage={errors.lastName?.message}
          renderField={(error) => <TextField id={'lastName'} error={error} {...register('lastName')} />}
        />

        <FieldWrapper
          fieldId={'email'}
          label={'Email'}
          error={!!errors.email}
          errorMessage={errors.email?.message}
          onChange={() => setHasError(false)}
          renderField={(error) => <TextField id={'email'} error={error} {...register('email')} />}
        />

        {hasError && (
          <Alert severity={'warning'}>
            <AlertTitle sx={{ fontSize: 16 }} color={'inherit'}>
              Email not found on application
            </AlertTitle>
            The email address does not match any person on this application. Please ensure this email address is
            correct.
          </Alert>
        )}
      </Stack>
    </BaseDialog>
  );
};
