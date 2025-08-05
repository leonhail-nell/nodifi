import { Alert, CircularProgress, List, ListItem, MenuItem, Select, Stack, Typography } from '@mui/material';
import { EnablementEnumsSmsDocuments } from '@nodifi/types';
import { startCase } from 'lodash';
import { useCallback, useEffect, useMemo, useState } from 'react';
import { HTTP_STATUS, Modal } from '../../constants';
import {
  useGetPrivacyAndCreditGuideRecipients,
  useModal,
  useSendPrivacyAndCreditGuide,
  useValidatePrivacyAndCreditGuide,
} from '../../hooks';
import { useNotifications } from '../../providers/NotificationsProvider';
import { formatPhoneWithPattern } from '../../utils';
import { BaseDialog } from '../common/BaseDialog/BaseDialog.component';
import { FieldWrapper } from '../Forms/FieldWrapper/FieldWrapper.component';

export const SendPrivacyPolicyAndCreditGuideDialog = ({
  application,
  isCommercial,
}: {
  application?: string;
  isCommercial: boolean;
}) => {
  const [, close, isOpen] = useModal(Modal.SendPrivacyPolicyAndCreditGuideDialog);
  const [showActiveLink, setShowActiveLink] = useState<boolean>(true);
  const [selectedPerson, setSelectedPerson] = useState<string | null>(null);
  const { data: recipients } = useGetPrivacyAndCreditGuideRecipients(application, { enabled: !!application && isOpen });
  const {
    error: validatePrivacyAndCreditGuideErrorData,
    refetch: validatePrivacyAndCreditGuideRefetch,
    isError: validatePrivacyAndCreditGuideError,
    isLoading: validatePrivacyAndCreditGuideIsLoading,
    isFetching: validatePrivacyAndCreditGuideIsFetching,
  } = useValidatePrivacyAndCreditGuide(application, selectedPerson);
  const { addNotification } = useNotifications();

  const activeLink = useMemo(() => {
    const selectedRecipient = recipients?.find((recipient) => recipient.id === selectedPerson);
    const activeLink = selectedRecipient?.currentDocuments.find(
      (document) => document.type === EnablementEnumsSmsDocuments.PrivacyAndOrCreditGuideAndQuote
    );

    return activeLink?.url;
  }, [selectedPerson, recipients]);

  const {
    mutate: sendPrivacyAndCreditGuide,
    reset: resetSendPrivacyAndCreditGuide,
    isLoading: isSendingPrivacyAndCreditGuide,
    isError: sendPrivacyAndCreditGuideError,
  } = useSendPrivacyAndCreditGuide();

  const refreshState = useCallback(() => {
    setSelectedPerson(null);
    setShowActiveLink(true);
    resetSendPrivacyAndCreditGuide();
  }, [resetSendPrivacyAndCreditGuide]);

  const handleSendPrivacyAndCreditGuide = useCallback(async () => {
    setShowActiveLink(false);

    sendPrivacyAndCreditGuide(
      {
        application,
        person: selectedPerson ?? '',
      },
      {
        onSuccess: () => {
          addNotification({
            title: isCommercial
              ? 'Sent privacy policy successfully!'
              : 'Sent privacy policy and credit guide successfully!',
            severity: 'success',
          });
          refreshState();
          close();
        },
        onError: () => {
          addNotification({
            title: isCommercial ? 'Failed to send privacy policy.' : 'Failed to send privacy policy and credit guide.',
            severity: 'error',
          });
          refreshState();
          close();
        },
      }
    );
  }, [addNotification, application, close, isCommercial, refreshState, selectedPerson, sendPrivacyAndCreditGuide]);

  /**
   * This function primarily handles when all required fields are not set for a recipient.
   * It is done by checking which of the fields returned from the API are null.
   */
  const recipientLabel = useCallback((recipient: App.Enablement.Data.Responses.ContactInformationData) => {
    const fieldNamesWithNullValue = Object.entries(recipient)
      .filter((field) => !field[1])
      .map((field) => startCase(field[0]));

    if (fieldNamesWithNullValue.length === 1) {
      return `${recipient.name} - No ${fieldNamesWithNullValue[0]} Set`;
    }

    if (fieldNamesWithNullValue.length > 1) {
      const lastFieldName = fieldNamesWithNullValue.pop();

      return `${recipient.name} - No ${fieldNamesWithNullValue.join(', ')} or ${lastFieldName} Set`;
    }

    return `${recipient.name} - ${formatPhoneWithPattern(recipient.mobile)}`;
  }, []);

  const isDropdownOptionDisabled = useCallback((recipient: App.Enablement.Data.Responses.ContactInformationData) => {
    return !recipient.mobile || !recipient.email || !recipient.firstName || !recipient.lastName;
  }, []);

  const isSendButtonDisabled = useMemo(() => {
    return (
      validatePrivacyAndCreditGuideError ||
      !selectedPerson ||
      isSendingPrivacyAndCreditGuide ||
      validatePrivacyAndCreditGuideIsLoading ||
      validatePrivacyAndCreditGuideIsFetching
    );
  }, [
    validatePrivacyAndCreditGuideError,
    isSendingPrivacyAndCreditGuide,
    selectedPerson,
    validatePrivacyAndCreditGuideIsLoading,
    validatePrivacyAndCreditGuideIsFetching,
  ]);

  const errors = useMemo(() => {
    return Object.entries(validatePrivacyAndCreditGuideErrorData?.response?.data.errors || {}).map(([field]) =>
      startCase(field)
    );
  }, [validatePrivacyAndCreditGuideErrorData?.response?.data.errors]);

  useEffect(() => {
    if (selectedPerson) {
      validatePrivacyAndCreditGuideRefetch();
    }
  }, [selectedPerson, validatePrivacyAndCreditGuideRefetch]);

  return (
    <BaseDialog
      title={isCommercial ? 'Send Privacy' : 'Send Privacy Policy and Credit Guide & Quote'}
      titleProps={{
        variant: 'h6',
      }}
      primaryAction={{
        text: 'Send',
        onClick: handleSendPrivacyAndCreditGuide,
        buttonProps: {
          variant: 'text',
          color: 'primary',
          disabled: isSendButtonDisabled,
          loading: isSendingPrivacyAndCreditGuide,
        },
      }}
      secondaryAction={{
        text: 'Cancel',
        onClick: () => {
          refreshState();
          close();
        },
        buttonProps: {
          variant: 'text',
          color: 'inherit',
        },
      }}
      open={isOpen}
      onClose={() => {
        refreshState();
        close();
      }}
      maxWidth={'md'}
    >
      {!isCommercial && (
        <Stack spacing={1} mb={2}>
          <Typography color={'text.secondary'}>
            <strong>Applicants</strong> will receive a privacy statement, credit guide & quote to sign. A
            <strong> non-borrowing spouse</strong> will only receive a privacy statement.
          </Typography>
        </Stack>
      )}

      <FieldWrapper
        fieldId={'person'}
        label={'Select Person'}
        renderField={() => (
          <Select
            data-testid={'person'}
            onChange={(e) => {
              setSelectedPerson(e.target.value);
            }}
            value={selectedPerson || ''}
          >
            {recipients?.map((recipient) => (
              <MenuItem key={recipient.id} value={recipient.id} disabled={isDropdownOptionDisabled(recipient)}>
                {recipientLabel(recipient)}
              </MenuItem>
            ))}
          </Select>
        )}
      />

      {validatePrivacyAndCreditGuideIsFetching && (
        <Alert
          className={'mb-2'}
          severity={'info'}
          iconMapping={{
            info: <CircularProgress size={16} />,
          }}
          sx={{
            '& .MuiAlert-icon': {
              'align-items': 'center',
            },
          }}
        >
          Validating data required for document
        </Alert>
      )}

      {showActiveLink && activeLink && (
        <Stack spacing={1} mb={2}>
          <Typography>
            <strong>Active Link</strong>
          </Typography>
          <Typography color={'text.secondary'}>
            There is an existing link for the person selected that can be sent directly to the client for signing.
            <br />
            <Typography color={'info'}>{activeLink}</Typography>
            <br />
            Note: This link will be re-generated if the document is sent via the action below.
          </Typography>
        </Stack>
      )}

      {validatePrivacyAndCreditGuideError && (
        <>
          <Alert severity={'error'}>
            <Stack spacing={1}>
              <Typography variant={'body2'}>Failed to validate document.</Typography>

              {validatePrivacyAndCreditGuideErrorData.status === HTTP_STATUS.UNPROCESSABLE_ENTITY &&
              errors.length > 0 ? (
                <Typography variant={'body2'} fontWeight={400}>
                  The following data is missing, please contact your broker success manager for assistance.
                </Typography>
              ) : (
                <Typography variant={'body2'} fontWeight={400}>
                  Please contact your broker success manager for assistance.
                </Typography>
              )}
            </Stack>

            {validatePrivacyAndCreditGuideErrorData.status === HTTP_STATUS.UNPROCESSABLE_ENTITY &&
              errors.length > 0 && (
                <List dense>
                  {errors.map((field) => (
                    <ListItem key={field} sx={{ fontWeight: 400 }}>
                      {field}
                    </ListItem>
                  ))}
                </List>
              )}
          </Alert>
        </>
      )}

      {sendPrivacyAndCreditGuideError && (
        <Alert severity={'error'}>
          <Typography variant={'body2'} fontWeight={400}>
            Failed to send document.
          </Typography>
        </Alert>
      )}
    </BaseDialog>
  );
};
