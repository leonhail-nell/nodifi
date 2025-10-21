import { zodResolver } from '@hookform/resolvers/zod';
import ContentCopyIcon from '@mui/icons-material/ContentCopy';
import {
  Alert,
  AlertTitle,
  Autocomplete,
  Box,
  Button,
  Checkbox,
  createFilterOptions,
  Divider,
  FormControlLabel,
  Radio,
  RadioGroup,
  Stack,
  TextField,
  ToggleButton,
  Tooltip,
  Typography,
} from '@mui/material';
import { BankStatementsEnumsRequestType, BankStatementsEnumsStatementPeriod } from '@nodifi/types';
import { Children, cloneElement, isValidElement, useCallback, useMemo, useState } from 'react';
import { Controller, FormProvider, useForm } from 'react-hook-form';
import { useParams } from 'react-router-dom';
import { BaseDrawerSizes, MAX_SELECTED_INDIVIDUALS, Modal } from '../../../constants';
import {
  useApplicationType,
  useBusinesses,
  useGetBankStatement,
  useModal,
  useRevokeBankStatement,
  useSendBankStatement,
  useUpdateBankStatement,
} from '../../../hooks';
import { useNotifications } from '../../../providers';
import { sendBankStatementRequestSchema, SendBankStatementRequestSchemaType } from '../../../schemas';
import { BankStatementSendToOptionsType } from '../../../types';
import { BaseDrawer } from '../../common/BaseDrawer/BaseDrawer.component';
import { CheckboxField } from '../../Forms/CheckboxField.component';
import { FieldWrapper } from '../../Forms/FieldWrapper/FieldWrapper.component';
import { ToggleButtonField } from '../../Forms/ToggleButtonField.component';
import { SendBankStatementRequestRecipientListItem } from './SendBankStatementRequestRecipientListItem.component';

export const SendBankStatementRequestDrawer = () => {
  const { application } = useParams();
  const { isBusiness } = useApplicationType();
  const [, close, isOpen] = useModal(Modal.SendBankStatementRequestDrawer);
  const { data: businesses } = useBusinesses(application, { useErrorBoundary: true, enabled: !!application && isOpen });
  const { data: recipientData } = useGetBankStatement(application, !!application && isOpen);
  const {
    mutate: sendBankStatement,
    isLoading: isLoadingSendBankStatement,
    error: sendBankStatementError,
  } = useSendBankStatement();
  const {
    mutate: revokeBankStatement,
    isLoading: isLoadingRevokeBankStatement,
    error: revokeBankStatementError,
  } = useRevokeBankStatement();
  const {
    mutate: updateBankStatement,
    isLoading: isLoadingUpdateBankStatement,
    error: updateBankStatementError,
  } = useUpdateBankStatement();
  const [copiedValue, setCopiedValue] = useState<string>();
  const [revokeAccessId, setRevokeAccessId] = useState<string>();
  const [selectedExisitingAccess, setSelectedExisitingAccess] = useState('');
  const { addNotification } = useNotifications();

  const methods = useForm<SendBankStatementRequestSchemaType>({
    defaultValues: {
      recipient: null,
      sendToPhone: false,
      privacyConsent: false,
      statementPeriod: BankStatementsEnumsStatementPeriod.NinetyDays,
      requestType: BankStatementsEnumsRequestType.Individual,
      individuals: [],
      business: null,
    },
    resolver: zodResolver(sendBankStatementRequestSchema),
    mode: 'onBlur',
  });

  const {
    handleSubmit,
    control,
    watch,
    setValue,
    reset,
    formState: { errors },
  } = methods;

  const recipientValue = watch('recipient');
  const privacyConsentValue = watch('privacyConsent');
  const requestTypeValue = watch('requestType');
  const selectedIndividuals = watch('individuals');
  const selectedBusiness = watch('business');

  const sendToOptions = useMemo(
    () =>
      recipientData?.reduce<BankStatementSendToOptionsType[]>((acc, person) => {
        if (person.email) {
          acc.push({
            id: person.id,
            name: person.name,
            email: person.email,
            sent: Object.values(person.existingRequests).some(
              (request) => !request.sentViaSms && !request.isExpired && !request.isRevoked
            ),
          });
        }
        if (person.phone) {
          acc.push({
            id: person.id,
            name: person.name,
            phone: person.phone,
            sent: Object.values(person.existingRequests).some(
              (request) => request.sentViaSms && !request.isExpired && !request.isRevoked
            ),
          });
        }
        if (!person.phone && !person.email) {
          acc.push({
            id: person.id,
            name: person.name,
          });
        }
        return acc;
      }, []),
    [recipientData]
  );

  const filterOptions = useMemo(
    () =>
      createFilterOptions({
        matchFrom: 'any',
        stringify: (option: BankStatementSendToOptionsType) =>
          `${option.name} ${option.email || ''} ${option.phone || ''}`,
      }),
    []
  );

  const selectedRecipient = useMemo(
    () => (recipientValue ? (recipientData?.find((recipient) => recipient.id === recipientValue) ?? null) : null),
    [recipientValue, recipientData]
  );

  const existingAccessOptions = useMemo(
    () =>
      selectedRecipient
        ? Object.values(selectedRecipient.existingRequests).filter(
            (existingRequest) =>
              !existingRequest.isExpired && !existingRequest.isRevoked && !existingRequest.isCompleted
          )
        : [],
    [selectedRecipient]
  );

  const isSubjectsMissing = useMemo(
    () =>
      requestTypeValue === BankStatementsEnumsRequestType.Individual
        ? selectedIndividuals.length === 0
        : !selectedBusiness,
    [requestTypeValue, selectedIndividuals, selectedBusiness]
  );

  const isPrivacyConsentRequiredAndMissing = useMemo(
    () => selectedRecipient && !selectedRecipient.hasValidPrivacyStatement && !privacyConsentValue,
    [selectedRecipient, privacyConsentValue]
  );

  const isOperationLoading = useMemo(
    () => isLoadingUpdateBankStatement || isLoadingSendBankStatement,
    [isLoadingUpdateBankStatement, isLoadingSendBankStatement]
  );

  const handleChangeExisitingAccess = useCallback(
    (existingAccess: App.BankStatements.Data.ExistingRequestData | null) => {
      if (existingAccess) {
        setValue('requestType', existingAccess.requestType);
        setValue('statementPeriod', `${existingAccess.statementPeriod}`);
        if (existingAccess.requestType === BankStatementsEnumsRequestType.Individual) {
          setValue(
            'individuals',
            Object.values(existingAccess.subjects).map((sub) => sub.id)
          );
        } else {
          setValue('business', Object.values(existingAccess.subjects).at(0)?.id ?? null);
        }
      } else {
        setValue('requestType', BankStatementsEnumsRequestType.Individual);
        setValue('statementPeriod', BankStatementsEnumsStatementPeriod.NinetyDays);
        setValue('individuals', []);
        setValue('business', null);
      }

      setSelectedExisitingAccess(existingAccess?.id ?? '');
    },
    [setSelectedExisitingAccess, setValue]
  );

  const handleCopy = useCallback((text: string) => {
    navigator.clipboard.writeText(text);
    setCopiedValue(text);
    setTimeout(() => setCopiedValue(undefined), 1500);
  }, []);

  const handleRevokeAccess = useCallback(
    ({ id }: App.BankStatements.Data.ExistingRequestData) => {
      if (!application || !id) {
        return addNotification({
          title: 'Failed to revoke bank statement',
          severity: 'error',
        });
      }

      setRevokeAccessId(id);

      revokeBankStatement(
        {
          application,
          bankStatement: id,
        },
        {
          onSuccess: () => {
            if (selectedExisitingAccess === id) {
              setSelectedExisitingAccess('');
              setValue('requestType', BankStatementsEnumsRequestType.Individual);
              setValue('statementPeriod', BankStatementsEnumsStatementPeriod.NinetyDays);
              setValue('individuals', []);
              setValue('business', null);
            }
          },
        }
      );
    },
    [
      revokeBankStatement,
      application,
      addNotification,
      setRevokeAccessId,
      selectedExisitingAccess,
      setSelectedExisitingAccess,
      setValue,
    ]
  );

  const handleClose = useCallback(() => {
    close();
    reset();
  }, [reset, close]);

  const handleSendRequest = useCallback(() => {
    handleSubmit(
      (data) => {
        sendBankStatement(
          {
            application,
            data,
          },
          {
            onSuccess: () => {
              addNotification({
                severity: 'success',
                title: `Bank Statement Request Sent`,
              });
              handleClose();
            },
          }
        );
      },
      (errors) => console.error('Form errors: ', errors)
    )();
  }, [addNotification, handleSubmit, handleClose, sendBankStatement, application]);

  const handleResendRequest = useCallback(() => {
    handleSubmit(
      (data) => {
        updateBankStatement(
          {
            application,
            bankStatementRequest: selectedExisitingAccess,
            data: {
              ...data,
              notifyRecipient: true,
            },
          },
          {
            onSuccess: () => {
              addNotification({
                severity: 'success',
                title: `Bank Statement Request Sent`,
              });
              handleClose();
            },
          }
        );
      },
      (errors) => console.error('Form errors: ', errors)
    )();
  }, [addNotification, handleSubmit, handleClose, application, selectedExisitingAccess, updateBankStatement]);

  const handleSaveConfiguration = useCallback(() => {
    handleSubmit(
      (data) => {
        updateBankStatement(
          {
            application,
            bankStatementRequest: selectedExisitingAccess,
            data,
          },
          {
            onSuccess: () => {
              addNotification({
                severity: 'success',
                title: 'Configuration Saved',
              });
              handleClose();
            },
          }
        );
      },
      (errors) => console.error('Form errors: ', errors)
    )();
  }, [addNotification, handleSubmit, handleClose, selectedExisitingAccess, application, updateBankStatement]);

  const checkSelectedIndividual = useCallback(
    (id: string) => {
      if (selectedIndividuals.length < MAX_SELECTED_INDIVIDUALS) {
        return false;
      }
      return !selectedIndividuals.includes(id);
    },
    [selectedIndividuals]
  );

  const hasNotRecievedPrivacyConsent = useMemo(
    () =>
      requestTypeValue === BankStatementsEnumsRequestType.BusinessEntity
        ? !selectedRecipient?.hasValidPrivacyStatement
        : !!selectedIndividuals.filter(
            (individual) => !recipientData?.find((recipient) => recipient.id === individual)?.hasValidPrivacyStatement
          ).length,
    [recipientData, requestTypeValue, selectedIndividuals, selectedRecipient]
  );

  return (
    <BaseDrawer
      title={'Send Bank Statement Request'}
      open={isOpen}
      onClose={handleClose}
      primaryAction={{
        text: selectedExisitingAccess ? 'Re-Send Request' : 'Send Request',
        onClick: selectedExisitingAccess ? handleResendRequest : handleSendRequest,
        buttonProps: {
          disabled: !selectedRecipient || isSubjectsMissing || isPrivacyConsentRequiredAndMissing || isOperationLoading,
          loading: isOperationLoading,
          'data-dd-action-name': selectedExisitingAccess
            ? 'Re-Send Bank Statement Request'
            : 'Send Bank Statement Request',
        },
      }}
      secondaryAction={{
        text: 'Cancel',
        onClick: handleClose,
      }}
      {...(!!selectedExisitingAccess && {
        tertiaryAction: {
          text: 'Save Configuration',
          onClick: handleSaveConfiguration,
          buttonProps: {
            disabled:
              !selectedRecipient || isSubjectsMissing || isPrivacyConsentRequiredAndMissing || isOperationLoading,
            loading: isLoadingSendBankStatement || isLoadingUpdateBankStatement,
            'data-dd-action-name': 'Save Bank Statement Configuration',
          },
        },
      })}
      size={{ sx: BaseDrawerSizes.sm, md: BaseDrawerSizes.lg }}
      {...(selectedRecipient &&
        (sendBankStatementError || updateBankStatementError || revokeBankStatementError) && {
          alertProps: {
            children:
              sendBankStatementError?.response?.data?.message ||
              updateBankStatementError?.response?.data?.message ||
              revokeBankStatementError?.response?.data?.message,
            severity: 'error',
          },
        })}
    >
      <Stack spacing={2} paddingY={1}>
        <Typography color="text.secondary">
          Configure which individual on the application should be sent the bank statement request, and what data should
          be requested.
        </Typography>

        <FormProvider {...methods}>
          <FieldWrapper
            fieldId={'recipient'}
            label={'Send To'}
            error={!!errors.recipient}
            errorMessage={errors.recipient?.message}
            renderField={(error, id) => (
              <Controller
                control={control}
                name={'recipient'}
                render={({ field: { ref, onChange, value, ...field } }) => (
                  <Autocomplete
                    id={id}
                    disableClearable
                    groupBy={(option) => option.name}
                    getOptionLabel={(option) =>
                      option.phone ? `${option.name} - ${option.phone}` : `${option.name} - ${option.email}`
                    }
                    onChange={(_, data) => {
                      onChange(data.id);
                      setValue('sendToPhone', !!data?.phone);
                      setSelectedExisitingAccess('');
                    }}
                    value={sendToOptions?.find((o) => o.id === value)}
                    options={sendToOptions ?? []}
                    filterOptions={filterOptions}
                    getOptionDisabled={(option) => !option.email && !option.phone}
                    renderInput={(params) => <TextField {...params} error={error} {...field} inputRef={ref} />}
                    renderOption={(props, option) => (
                      <SendBankStatementRequestRecipientListItem
                        props={props}
                        phone={option.phone}
                        email={option.email}
                        sent={option.sent}
                      />
                    )}
                    renderGroup={(params) => (
                      <li key={params.key}>
                        <Typography color="text.secondary" pl={2}>
                          {params.group}
                        </Typography>
                        <ul>
                          {Children.map(params.children, (child) =>
                            isValidElement(child) ? cloneElement(child) : child
                          )}
                        </ul>
                      </li>
                    )}
                  />
                )}
              />
            )}
          />

          {selectedRecipient && hasNotRecievedPrivacyConsent && (
            <Stack spacing={1}>
              <Alert severity="warning">
                <AlertTitle>No valid privacy statement.</AlertTitle>
                {requestTypeValue === BankStatementsEnumsRequestType.BusinessEntity ? (
                  <Typography>
                    Bank statement request can not be sent to an individual without a signed privacy statement.
                  </Typography>
                ) : (
                  <Typography>
                    Bank statement request can not be sent for an individual without a signed privacy statement.
                  </Typography>
                )}
              </Alert>
              <FormControlLabel
                sx={{ px: 2 }}
                label={'I have manually received privacy consent for this request.'}
                control={<CheckboxField control={control} name={`privacyConsent`} />}
              />
            </Stack>
          )}

          {!!existingAccessOptions.length && (
            <Box p={2} bgcolor={(theme) => theme.palette.grey[50]} borderRadius={1}>
              <Typography variant="body2">Existing access</Typography>
              <FieldWrapper
                fieldId={'exisitingAccess'}
                fullWidth
                disableHelperText
                renderField={() => (
                  <RadioGroup
                    value={selectedExisitingAccess}
                    data-testid={'existing-access-radio-group'}
                    onChange={(_, value) => {
                      handleChangeExisitingAccess(existingAccessOptions.find((access) => access?.id === value) ?? null);
                    }}
                  >
                    {existingAccessOptions.map((request) => (
                      <Stack
                        key={request.id}
                        direction={'row'}
                        alignItems={'center'}
                        justifyContent={'space-between'}
                        pl={2}
                      >
                        <FormControlLabel value={request.id} control={<Radio />} label={''} />
                        <Stack flex={2} mr={2}>
                          <Typography variant="small" color="textPrimary" fontWeight="strong">
                            {Object.values(request.subjects)
                              .map((subject) => subject.name)
                              .join(', ')}
                          </Typography>
                          <Tooltip placement="top" open={copiedValue === request.link} title="Copied to clipboard">
                            <Stack
                              direction={'row'}
                              alignItems={'center'}
                              onClick={() => handleCopy(request.link)}
                              sx={{ cursor: 'pointer' }}
                            >
                              <Typography color="info" sx={{ wordBreak: 'break-all' }}>
                                {request.link}
                                <ContentCopyIcon color="info" fontSize="small" sx={{ ml: 1 }} />
                              </Typography>
                            </Stack>
                          </Tooltip>
                        </Stack>
                        <Button
                          variant="text"
                          color="error"
                          disabled={isLoadingRevokeBankStatement && revokeAccessId === request.id}
                          loading={isLoadingRevokeBankStatement && revokeAccessId === request.id}
                          onClick={() => handleRevokeAccess(request)}
                          data-dd-action-name="Revoke Bank Statement Access"
                        >
                          Revoke Access
                        </Button>
                      </Stack>
                    ))}
                    <Stack direction={'row'} alignItems={'center'} justifyContent={'space-between'} pl={2}>
                      <FormControlLabel value={''} control={<Radio />} label={''} />
                      <Stack flex={1}>
                        <Typography variant="small" color="textPrimary" fontWeight="strong">
                          New Bank Statement Request
                        </Typography>
                      </Stack>
                    </Stack>
                  </RadioGroup>
                )}
              />
            </Box>
          )}

          <FieldWrapper
            fieldId={'statementPeriod'}
            label={'Statement Period'}
            renderField={(_, id) => (
              <ToggleButtonField control={control} name={'statementPeriod'} id={id}>
                {Object.values(BankStatementsEnumsStatementPeriod).map((period) => (
                  <ToggleButton key={period} value={period}>
                    {period} Days
                  </ToggleButton>
                ))}
              </ToggleButtonField>
            )}
          />

          {isBusiness && (
            <FieldWrapper
              fieldId={'requestType'}
              label={'Request Type'}
              renderField={(_, id) => (
                <ToggleButtonField control={control} name={'requestType'} id={id}>
                  <ToggleButton value={BankStatementsEnumsRequestType.Individual}>Individual</ToggleButton>
                  <ToggleButton value={BankStatementsEnumsRequestType.BusinessEntity}>Business Entity</ToggleButton>
                </ToggleButtonField>
              )}
            />
          )}

          {requestTypeValue === BankStatementsEnumsRequestType.Individual && !!recipientData && (
            <Stack spacing={1}>
              <Typography variant="h6">Individuals</Typography>
              <Typography color="text.secondary">
                Select 1 or 2 (joint) individuals you would like to request bank statements from.
              </Typography>
              <FieldWrapper
                label=""
                fieldId="individuals"
                error={!!errors.individuals}
                errorMessage={errors.individuals?.message}
                renderField={() => (
                  <>
                    {recipientData.map((person, index) => (
                      <>
                        <Controller
                          name={`individuals`}
                          control={control}
                          render={({ field: { onChange, ...field } }) => (
                            <FormControlLabel
                              label={person.name}
                              sx={{ px: 2 }}
                              disabled={checkSelectedIndividual(person.id)}
                              control={
                                <Checkbox
                                  {...field}
                                  onChange={(e, d) =>
                                    onChange(
                                      d
                                        ? [...selectedIndividuals, e.currentTarget.value]
                                        : selectedIndividuals.filter((s) => s !== e.currentTarget.value)
                                    )
                                  }
                                  checked={!!selectedIndividuals?.includes(person.id)}
                                  value={person.id}
                                />
                              }
                            />
                          )}
                        />
                        {index !== recipientData.length - 1 && <Divider />}
                      </>
                    ))}
                  </>
                )}
              />
            </Stack>
          )}
          {requestTypeValue === BankStatementsEnumsRequestType.BusinessEntity && !!businesses && (
            <Stack spacing={1}>
              <Typography variant="h6">Entities</Typography>
              <FieldWrapper
                fieldId={'business'}
                label={''}
                fullWidth
                disableHelperText
                renderField={() => (
                  <Controller
                    name={`business`}
                    control={control}
                    render={({ field }) => (
                      <RadioGroup {...field}>
                        {businesses.map((business, index) => (
                          <>
                            <FormControlLabel
                              value={business.id}
                              control={<Radio />}
                              label={business.name || business.id}
                              key={business.id}
                              sx={{ px: 2 }}
                            />
                            {index !== businesses.length - 1 && <Divider />}
                          </>
                        ))}
                      </RadioGroup>
                    )}
                  />
                )}
              />
            </Stack>
          )}
        </FormProvider>
      </Stack>
    </BaseDrawer>
  );
};
