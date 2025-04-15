import { zodResolver } from '@hookform/resolvers/zod';
import {
  Alert,
  AlertTitle,
  Autocomplete,
  FilterOptionsState,
  Stack,
  TextField,
  Typography,
  createFilterOptions,
} from '@mui/material';
import { useCallback, useState } from 'react';
import { Controller, useForm } from 'react-hook-form';
import { Modal } from '../../constants';
import { useGetPrivacyAndCreditGuideRecipients, useModal, useSendFactFind } from '../../hooks';
import { useNotifications } from '../../providers';
import { SendFactFindSchemaType, sendFactFindSchema } from '../../schemas';
import { BaseDialog } from '../common/BaseDialog/BaseDialog.component';
import { FieldWrapper } from '../Forms/FieldWrapper/FieldWrapper.component';

export const SendFactFindDialog = ({ application }: { application?: string }) => {
  const [, close, isOpen] = useModal(Modal.SendFactFindDialog);
  const [hasWarning, setHasWarning] = useState<boolean>(false);
  const { addNotification } = useNotifications();
  const { data: recipients } = useGetPrivacyAndCreditGuideRecipients(application, { enabled: !!application && isOpen });

  const methods = useForm<SendFactFindSchemaType>({
    resolver: zodResolver(sendFactFindSchema),
    defaultValues: {
      email: '',
    },
    mode: 'onChange',
  });

  const {
    control,
    handleSubmit,
    formState: { errors, isValid },
    reset,
  } = methods;

  const { mutate: sendFactFind, isLoading: isSendingFactFind } = useSendFactFind();

  const handleFormReset = useCallback(() => {
    if (hasWarning) {
      setHasWarning(false);
      recipients?.pop();
    }

    reset();
    close();
  }, [close, hasWarning, recipients, reset]);

  const handleSendFactFind = useCallback(async () => {
    handleSubmit(
      (data) => {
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
              handleFormReset();
            },
          }
        );
      },
      (errors) => console.error('Form errors: ', errors)
    )();
  }, [addNotification, application, handleFormReset, handleSubmit, sendFactFind]);

  const isSendButtonDisabled = useCallback(() => {
    return !isValid || isSendingFactFind;
  }, [isSendingFactFind, isValid]);

  const filter = createFilterOptions<App.Enablement.Data.Responses.ContactInformationData>();
  const filterOptions = useCallback(
    (
      options: App.Enablement.Data.Responses.ContactInformationData[],
      params: FilterOptionsState<App.Enablement.Data.Responses.ContactInformationData>
    ) => {
      const filtered = filter(options, params);

      if (params.inputValue !== '') {
        filtered.push({
          id: 'other',
          name: '',
          firstName: '',
          lastName: '',
          mobile: '',
          email: params.inputValue,
          currentDocuments: [],
        });
      }
      return filtered;
    },
    [filter]
  );

  const handleOptionLabel = useCallback(
    (option: App.Enablement.Data.Responses.ContactInformationData) => {
      if (option.id === 'other') {
        return hasWarning && option.email ? option.email : `Invite ${option.email}`;
      }

      return `${option.name} - ${option.email ?? 'No Email Set'}`;
    },
    [hasWarning]
  );

  return (
    <BaseDialog
      title={'Invite Applicant to Edit'}
      titleProps={{
        variant: 'h6',
      }}
      primaryAction={{
        text: 'Send Invite',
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
      <Stack spacing={2}>
        <Typography color={'textSecondary'}>
          Select an existing applicant or enter a custom email address to send the invite to edit.
        </Typography>

        <FieldWrapper
          fieldId={'email'}
          label={'Email'}
          error={!!errors?.email}
          errorMessage={errors?.email?.message}
          renderField={(error) => (
            <Controller
              control={control}
              name={'email'}
              render={({ field: { ref, onChange, value, ...field } }) => (
                <Autocomplete
                  id={'email'}
                  onChange={(_, data) => {
                    onChange(data?.email ?? '');

                    if (data?.id === 'other') {
                      setHasWarning(true);
                      recipients?.push(data);
                      return;
                    }

                    if (recipients?.find((r) => r.id === 'other')) {
                      recipients?.pop();
                      setHasWarning(false);
                    }
                  }}
                  value={recipients?.find((r) => r.email === value) || null}
                  getOptionLabel={(option) => handleOptionLabel(option)}
                  isOptionEqualToValue={(option, value) => option.id === value.id}
                  options={recipients ?? []}
                  renderInput={(params) => <TextField {...params} error={error} {...field} inputRef={ref} />}
                  filterOptions={(options, params) => filterOptions(options, params)}
                  getOptionDisabled={(option) => !option.email}
                  filterSelectedOptions
                  openOnFocus={false}
                />
              )}
            />
          )}
        />

        {hasWarning && (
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
