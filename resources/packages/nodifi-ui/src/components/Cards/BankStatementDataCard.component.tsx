import { Button, Stack } from '@mui/material';
import { useCallback, useMemo } from 'react';
import { useParams } from 'react-router-dom';
import { BankStatementDataDrawer, Logo, SendBankStatementRequestDrawer } from '../../components';
import { BankStatementLogos, Modal } from '../../constants';
import { useAutoApplyBankStatement, useGetBankStatement, useModal, useNode } from '../../hooks';
import { useNotifications } from '../../providers';

export const BankStatementDataCard = () => {
  const { application, node } = useParams();
  const { data: nodeData } = useNode(application, node);
  const { data: recipientData } = useGetBankStatement(application, !!application);
  const [openBankStatementDataDrawer] = useModal(Modal.BankStatementDataDrawer);
  const [openSendBankStatementRequestDrawer] = useModal(Modal.SendBankStatementRequestDrawer);
  const { addNotification } = useNotifications();
  const { mutate: autoApplyBankStatement, isLoading: isLoadingAutoApplyBankStatement } = useAutoApplyBankStatement();

  const bankStatements = useMemo(
    () =>
      recipientData
        ? Object.values(recipientData)
            .flatMap((recipient) => Object.values(recipient.existingRequests))
            .filter((request) => !request.isExpired && !request.isRevoked)
        : [],
    [recipientData]
  );

  const handleAutoApply = useCallback(() => {
    if (!application) {
      addNotification({
        title: 'Failed to apply bank statement living expenses',
        severity: 'error',
      });
      return;
    }

    autoApplyBankStatement(
      {
        application,
        person: nodeData?.entity.id,
      },
      {
        onSuccess: () => {
          return addNotification({
            title: 'Applied bank statement living expenses',
            severity: 'success',
          });
        },
        onError: () => {
          return addNotification({
            title: 'Failed to apply bank statement living expenses',
            severity: 'error',
          });
        },
      }
    );
  }, [addNotification, autoApplyBankStatement, application, nodeData?.entity.id]);

  return (
    <Stack
      spacing={2}
      alignItems={'center'}
      justifyContent={'space-between'}
      flexDirection={'row'}
      sx={(theme) => ({
        border: theme.palette.grey[300],
        borderWidth: 1,
        flexGrow: 1,
        borderStyle: 'solid',
        padding: 2,
        borderRadius: 1,
      })}
    >
      <Logo
        src={BankStatementLogos.illion ?? `${import.meta.env.VITE_S3_URL}/img/no-image.png`}
        alt={'Illion Insights'}
        flexGrow={1}
        maxWidth={136}
        maxHeight={32}
      />

      {recipientData && (
        <Stack flexDirection={'row'} alignItems={'center'} spacing={2}>
          {bankStatements.length > 0 ? (
            <>
              <Button
                variant="light"
                color="primary"
                onClick={openBankStatementDataDrawer}
                disabled={isLoadingAutoApplyBankStatement}
                loading={isLoadingAutoApplyBankStatement}
                sx={{ whiteSpace: 'nowrap' }}
              >
                Review & Apply
              </Button>
              <Button
                variant="contained"
                color="primary"
                disabled={isLoadingAutoApplyBankStatement}
                loading={isLoadingAutoApplyBankStatement}
                onClick={handleAutoApply}
                sx={{ whiteSpace: 'nowrap' }}
              >
                Auto Apply
              </Button>
            </>
          ) : (
            <Button
              variant="contained"
              color="primary"
              onClick={openSendBankStatementRequestDrawer}
              sx={{ whiteSpace: 'nowrap' }}
            >
              Send Request
            </Button>
          )}
        </Stack>
      )}

      <BankStatementDataDrawer />
      <SendBankStatementRequestDrawer />
    </Stack>
  );
};
