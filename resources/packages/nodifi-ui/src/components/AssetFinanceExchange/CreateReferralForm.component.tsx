import Add from '@mui/icons-material/Add';
import {
  Autocomplete,
  Box,
  Divider,
  FormControlLabel,
  FormHelperText,
  List,
  ListItem,
  ListItemText,
  Stack,
  TextField,
  ToggleButton,
  Typography,
} from '@mui/material';
import { t } from '@nodifi/i18n';
import { NodifiEnumKindsPurchase } from '@nodifi/types';
import { ChangeEvent, useCallback, useMemo, useRef, useState } from 'react';
import { Controller, useFormContext } from 'react-hook-form';
import {
  CommercialLoanPurposeOptions,
  ConsumerLoanPurposeOptions,
  DOCUMENT_UPLOAD_ACCEPTED_EXTENSIONS,
  DOCUMENT_UPLOAD_MAX_FILE_SIZE,
  MAX_LOAN_AMOUNT,
  REFERRAL_MAX_FILES,
  REFERRAL_VALID_MIME_TYPES,
} from '../../constants';
import { CreateReferralFormSchemaType } from '../../schemas';
import { LayoutGrid } from '../common/LayoutGrid/LayoutGrid';
import { LayoutGridItem } from '../common/LayoutGrid/LayoutGridItem';
import { UploadDocumentFile } from '../DocumentCollection/UploadDocumentFile.component';
import { CheckboxField } from '../Forms/CheckboxField.component';
import { CurrencyField } from '../Forms/CurrencyField.component';
import { FieldWrapper } from '../Forms/FieldWrapper/FieldWrapper.component';
import { MaskedPhoneField } from '../Forms/MaskedPhoneField.component';
import { ToggleButtonField } from '../Forms/ToggleButtonField.component';

type CreateReferralFormProps = {
  disableNovatedLease?: boolean;
  files?: File[];
  onFilesChange?: (files: File[]) => void;
};

export const CreateReferralForm = ({
  disableNovatedLease = false,
  files: controlledFiles,
  onFilesChange,
}: CreateReferralFormProps) => {
  const {
    register,
    control,
    setValue,
    watch,
    trigger,
    formState: { errors },
  } = useFormContext<{ createReferralForm: CreateReferralFormSchemaType }>();

  const { loanPurpose, isNovatedLease, isForBusiness } = watch('createReferralForm');

  const [internalFiles, setInternalFiles] = useState<File[]>([]);
  const files = controlledFiles ?? internalFiles;
  const updateFiles = onFilesChange ?? setInternalFiles;
  const fileInputRef = useRef<HTMLInputElement>(null);

  const handleAddFiles = useCallback(
    (event: ChangeEvent<HTMLInputElement>): void => {
      const newFiles = Array.from(event.target.files ?? []);
      const validFiles = newFiles.filter(
        (file) =>
          (REFERRAL_VALID_MIME_TYPES as readonly string[]).includes(file.type) &&
          file.size <= DOCUMENT_UPLOAD_MAX_FILE_SIZE
      );
      updateFiles([...files, ...validFiles].slice(0, REFERRAL_MAX_FILES));
      event.target.value = '';
    },
    [files, updateFiles]
  );

  const handleRemoveFile = useCallback(
    (fileToRemove: File): void => {
      updateFiles(files.filter((file) => file !== fileToRemove));
    },
    [files, updateFiles]
  );

  const loanPurposeOptions = useMemo(
    () => (isForBusiness ? CommercialLoanPurposeOptions : ConsumerLoanPurposeOptions),
    [isForBusiness]
  );

  const showNovatedLeaseField = useMemo(
    () =>
      disableNovatedLease ? false : isForBusiness === false && loanPurpose === NodifiEnumKindsPurchase.MotorVehicle,
    [disableNovatedLease, isForBusiness, loanPurpose]
  );

  return (
    <Stack spacing={2}>
      <Stack spacing={2}>
        <Stack>
          <Typography variant={'h4'}>Lending Requirements</Typography>
          <Typography color={'text.secondary'}>Provide some background on your client’s needs for finance.</Typography>
        </Stack>

        <LayoutGrid container breakPoints={{ xs: 12, sm: 6, md: 4 }} columnSpacing={3} rowSpacing={2}>
          <FieldWrapper
            fieldId={'loanAmount'}
            label={'Preferred Loan Amount'}
            error={!!errors?.createReferralForm?.loanAmount}
            errorMessage={errors?.createReferralForm?.loanAmount?.message}
            renderField={(error) => (
              <CurrencyField
                id="loanAmount"
                name="createReferralForm.loanAmount"
                control={control}
                error={error}
                placeholder={'0'}
                maxValue={MAX_LOAN_AMOUNT}
              />
            )}
          />

          <FieldWrapper
            fieldId={'isForBusiness'}
            label="Is this for more than 50% business use?"
            error={!!errors?.createReferralForm?.isForBusiness}
            errorMessage={errors?.createReferralForm?.isForBusiness?.message}
            renderField={() => (
              <ToggleButtonField
                id={'isForBusiness'}
                name={'createReferralForm.isForBusiness'}
                control={control}
                exclusive
                onChange={(_, value) => {
                  trigger('createReferralForm.isForBusiness');

                  if (value) {
                    setValue('createReferralForm.isNovatedLease', false);
                  }

                  if (!value && !ConsumerLoanPurposeOptions.find((option) => option.value === loanPurpose)) {
                    setValue('createReferralForm.loanPurpose', '');
                  }
                }}
              >
                <ToggleButton value={true}>Yes</ToggleButton>
                <ToggleButton value={false}>No</ToggleButton>
              </ToggleButtonField>
            )}
          />

          <FieldWrapper
            fieldId={'loanPurpose'}
            label={'What is the loan purpose?'}
            renderField={() => (
              <Controller
                control={control}
                name={'createReferralForm.loanPurpose'}
                render={({ field: { value, onChange, ref, ...field } }) => (
                  <Autocomplete
                    id={'loanPurpose'}
                    options={loanPurposeOptions}
                    groupBy={(option) => option.category}
                    getOptionLabel={(option) => option.label}
                    disabled={isForBusiness === undefined}
                    isOptionEqualToValue={(option, value) => option.value === value.value}
                    value={loanPurposeOptions.find((loan) => loan.value === value) ?? null}
                    onChange={(_, selected) => {
                      onChange(selected?.value);

                      if (selected?.value !== NodifiEnumKindsPurchase.MotorVehicle) {
                        setValue('createReferralForm.isNovatedLease', false);
                      }
                    }}
                    {...field}
                    renderInput={(params) => <TextField {...params} inputRef={ref} />}
                    renderGroup={(params) => (
                      <ListItem key={params.key} sx={{ flexDirection: 'column', alignItems: 'stretch', padding: 0 }}>
                        {Array.isArray(params.children) && params.children.length > 1 && (
                          <ListItem sx={{ paddingX: 2, paddingY: 1 }}>
                            <ListItemText
                              primary={t(`kinds:${params.group}`)}
                              primaryTypographyProps={{
                                color: 'text.secondary',
                              }}
                            />
                          </ListItem>
                        )}
                        <List sx={{ paddingBlock: 1 }}>{params.children}</List>
                        <Divider />
                      </ListItem>
                    )}
                  />
                )}
              />
            )}
          />

          {showNovatedLeaseField ? (
            <FieldWrapper
              fieldId={'isNovatedLease'}
              label="Novated Lease?"
              tooltip={'Only available when the loan is for a motor vehicle and not for business use.'}
              error={!!errors?.createReferralForm?.isNovatedLease}
              errorMessage={errors?.createReferralForm?.isNovatedLease?.message}
              renderField={() => (
                <ToggleButtonField
                  id={'isNovatedLease'}
                  name={'createReferralForm.isNovatedLease'}
                  control={control}
                  onChange={() => {
                    trigger('createReferralForm.isNovatedLease');
                  }}
                  exclusive
                >
                  <ToggleButton value={true}>Yes</ToggleButton>
                  <ToggleButton value={false}>No</ToggleButton>
                </ToggleButtonField>
              )}
            />
          ) : null}

          {isNovatedLease ? (
            <LayoutGridItem breakPoints={{ xs: 12, md: 8 }}>
              <FieldWrapper
                fieldId={'employerName'}
                label={'Employer Name'}
                error={!!errors?.createReferralForm?.employerName}
                errorMessage={errors?.createReferralForm?.employerName?.message}
                renderField={(error) => (
                  <TextField id={'employerName'} {...register('createReferralForm.employerName')} error={error} />
                )}
              />
            </LayoutGridItem>
          ) : null}

          <LayoutGridItem breakPoints={{ xs: 12 }}>
            <FieldWrapper
              fieldId={'submissionNotes'}
              label={'Submission Notes'}
              error={!!errors?.createReferralForm?.submissionNotes}
              errorMessage={errors?.createReferralForm?.submissionNotes?.message}
              renderField={(error) => (
                <TextField
                  id={'submissionNotes'}
                  rows={4}
                  multiline
                  {...register('createReferralForm.submissionNotes')}
                  error={error}
                />
              )}
            />
          </LayoutGridItem>
        </LayoutGrid>
      </Stack>
      <Stack spacing={2}>
        <Stack>
          <Typography variant={'h4'}>Client Details</Typography>
          <Typography color={'text.secondary'}>
            These will be used let us get in contact for the referral, please ensure you have permission to pass any
            personal details onto us.
          </Typography>
        </Stack>

        <LayoutGrid container breakPoints={{ xs: 12, sm: 6, md: 4 }} columnSpacing={3} rowSpacing={2}>
          <FieldWrapper
            fieldId={'firstName'}
            label={'First Name'}
            error={!!errors?.createReferralForm?.firstName}
            errorMessage={errors?.createReferralForm?.firstName?.message}
            renderField={(error) => (
              <TextField id={'firstName'} {...register('createReferralForm.firstName')} error={error} />
            )}
          />

          <FieldWrapper
            fieldId={'lastName'}
            label={'Last Name'}
            error={!!errors?.createReferralForm?.lastName}
            errorMessage={errors?.createReferralForm?.lastName?.message}
            renderField={(error) => (
              <TextField id={'lastName'} {...register('createReferralForm.lastName')} error={error} />
            )}
          />

          <FieldWrapper
            fieldId={'mobileNumber'}
            label={'Mobile Number'}
            error={!!errors?.createReferralForm?.mobileNumber}
            errorMessage={errors?.createReferralForm?.mobileNumber?.message}
            renderField={(error) => (
              <MaskedPhoneField
                id={'mobileNumber'}
                name={'createReferralForm.mobileNumber'}
                control={control}
                error={error}
              />
            )}
          />

          <LayoutGridItem breakPoints={{ xs: 12 }}>
            <FieldWrapper
              fieldId={'email'}
              label={'Email'}
              error={!!errors?.createReferralForm?.email}
              errorMessage={errors?.createReferralForm?.email?.message}
              renderField={(error) => (
                <TextField id={'email'} {...register('createReferralForm.email')} error={error} />
              )}
            />
          </LayoutGridItem>
        </LayoutGrid>
      </Stack>
      <Stack spacing={2}>
        <Typography variant="h4">File Upload</Typography>
        <Stack direction={{ xs: 'column', md: 'row' }} spacing={3}>
          <Box sx={{ flex: { md: '0 0 40%' } }}>
            <Typography color="text.secondary">
              If you have documents for the receiving broker, please upload them here.
            </Typography>
          </Box>
          <Box sx={{ flex: 1 }}>
            <Stack spacing={1}>
              <Stack
                component="label"
                p={1}
                direction="row"
                alignItems="center"
                sx={(theme) => ({
                  justifyContent: 'center',
                  cursor: files.length >= REFERRAL_MAX_FILES ? 'default' : 'pointer',
                  borderRadius: '4px',
                  borderWidth: 2,
                  borderStyle: 'dashed',
                  borderColor: theme.palette.info.main,
                })}
                onClick={() => fileInputRef.current?.click()}
              >
                <Typography display="flex" alignItems="center" gap={1} variant="body2" color="info">
                  <Add /> Add Files
                </Typography>
                <input
                  ref={fileInputRef}
                  type="file"
                  multiple
                  accept={DOCUMENT_UPLOAD_ACCEPTED_EXTENSIONS.join(',')}
                  onChange={handleAddFiles}
                  hidden
                />
              </Stack>
              {files.map((file) => (
                <Box key={`${file.name}-${file.lastModified}`} sx={{ borderBottom: 1, borderColor: 'divider', pb: 1 }}>
                  <UploadDocumentFile file={file} onFileDeleted={handleRemoveFile} />
                </Box>
              ))}
            </Stack>
          </Box>
        </Stack>
      </Stack>
      <FormControlLabel
        label={'I have obtained permission to supply these client details'}
        control={
          <CheckboxField
            control={control}
            onChange={() => {
              trigger('createReferralForm.hasClientsConsent');
            }}
            name={'createReferralForm.hasClientsConsent'}
          />
        }
      />
      {errors.createReferralForm?.hasClientsConsent && (
        <FormHelperText error>{errors.createReferralForm?.hasClientsConsent?.message}</FormHelperText>
      )}
    </Stack>
  );
};
