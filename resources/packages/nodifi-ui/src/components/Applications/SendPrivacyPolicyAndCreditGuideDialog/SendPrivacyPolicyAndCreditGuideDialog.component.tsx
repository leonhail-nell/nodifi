import { BaseDialog, FieldWrapper } from '@/components';
import { Modal } from '@/constants';
import { useGetPrivacyAndCreditGuideRecipients, useModal, useSendPrivacyAndCreditGuide } from '@/hooks';
import { useNotifications } from '@/providers';
import { formatPhoneWithPattern } from '@/utils';
import { Alert, MenuItem, Select, Typography } from '@mui/material';
import { startCase } from 'lodash';
import { useCallback, useState } from 'react';

export const SendPrivacyPolicyAndCreditGuideDialog = ({
  application,
  isCommercial,
}: {
  application?: string;
  isCommercial: boolean;
}) => {
  const [, close, isOpen] = useModal(Modal.SendPrivacyPolicyAndCreditGuideDialog);
  const [selectedPerson, setSelectedPerson] = useState<string | null>(null);
  const [hasError, setHasError] = useState<boolean>(false);
  const { data: recipients } = useGetPrivacyAndCreditGuideRecipients(application);
  const { addNotification } = useNotifications();

  const { mutate: sendPrivacyAndCreditGuide, isLoading: isSendingPrivacyAndCreditGuide } =
    useSendPrivacyAndCreditGuide();

  const handleSendPrivacyAndCreditGuide = useCallback(async () => {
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
          setSelectedPerson(null);
          close();
        },
        onError: () => {
          setHasError(true);
        },
      }
    );
  }, [addNotification, application, close, isCommercial, selectedPerson, sendPrivacyAndCreditGuide]);

  /**
   * This function primarily handles when all required fields are not set for a recipient.
   * It is done by checking which of the fields returned from the API are null.
   */
  const recipientLabel = useCallback((recipient: App.Enablement.Data.Responses.PrivacyPolicyRecipientData) => {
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

  const isDropdownOptionDisabled = useCallback(
    (recipient: App.Enablement.Data.Responses.PrivacyPolicyRecipientData) => {
      return !recipient.mobile || !recipient.email || !recipient.firstName || !recipient.lastName;
    },
    []
  );

  const isSendButtonDisabled = useCallback(() => {
    return hasError || !selectedPerson || isSendingPrivacyAndCreditGuide;
  }, [hasError, isSendingPrivacyAndCreditGuide, selectedPerson]);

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
          disabled: isSendButtonDisabled(),
          loading: isSendingPrivacyAndCreditGuide,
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
      <FieldWrapper
        fieldId={'person'}
        label={'Select Person'}
        renderField={() => (
          <Select
            onChange={(e) => {
              setSelectedPerson(e.target.value);
              setHasError(false);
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

      {hasError && (
        <Alert severity={'error'}>
          <Typography variant={'body2'}>
            Error. {isCommercial ? 'Failed to send privacy policy.' : 'Failed to send privacy policy and credit guide.'}
          </Typography>
        </Alert>
      )}
    </BaseDialog>
  );
};
