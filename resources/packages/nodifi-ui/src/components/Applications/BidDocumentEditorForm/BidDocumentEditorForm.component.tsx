import { CurrencyField, FieldWrapper, PercentageField, ToggleButtonField } from '@/components/Forms';
import { KeyValue, LayoutGrid, LayoutGridItem } from '@/components/common';
import { TargetMarketDeterminationLink } from '@/constants';
import { BidDocumentEditorFormSchemaType } from '@/schemas';
import { EnumsReferralHubsReferralHubFeeType } from '@/types/enums';
import InfoOutlined from '@mui/icons-material/InfoOutlined';
import { Alert, AlertTitle, Box, Grid, Link, Stack, TextField, ToggleButton, Typography } from '@mui/material';
import { useFormContext } from 'react-hook-form';

type BidDocumentEditorFormProps = {
  primaryLender?: App.Enablement.Data.Responses.LenderDetailsData;
  secondaryLender?: App.Enablement.Data.Responses.BidSecondaryLenderData;
  priorities?: string;
  loanAmount?: string | null;
  term?: string | null;
  payment?: string | null;
  paymentFrequency?: string | null;
  preferredLender?: string | null;
  bidSent?: boolean;
};

export const BidDocumentEditorForm = ({
  primaryLender,
  secondaryLender,
  loanAmount,
  priorities,
  term,
  payment,
  paymentFrequency,
  preferredLender,
  bidSent,
}: BidDocumentEditorFormProps) => {
  const {
    register,
    control,
    watch,
    formState: { errors },
  } = useFormContext<BidDocumentEditorFormSchemaType>();

  const [meetsTargetMarketDetermination, hasChangingCircumstances, payingReferralFees, referralFeeMethod] = watch([
    'meetsTargetMarketDetermination',
    'hasChangingCircumstances',
    'payingReferralFees',
    'referralFeeMethod',
  ]);

  return (
    <Stack spacing={2}>
      <Typography variant={'h5'}>Client Preferences and Priorities</Typography>

      <LayoutGrid container spacing={2} breakPoints={{ xs: 12, sm: 6, md: 4, lg: 3 }}>
        <KeyValue keyText={'Loan Amount'} valueText={loanAmount ?? '-'} />

        <KeyValue keyText={'Term'} valueText={term ?? '-'} />

        <KeyValue keyText={'Payment'} valueText={payment ?? '-'} />

        <KeyValue keyText={'Payment Frequency'} valueText={paymentFrequency ?? '-'} />

        <KeyValue keyText={'Preferred Lender'} valueText={preferredLender ?? '-'} />

        <LayoutGridItem breakPoints={{ xs: 12 }}>
          <KeyValue keyText={'Priorities'} valueText={priorities ?? '-'} />
        </LayoutGridItem>
      </LayoutGrid>

      <Stack spacing={1}>
        <Stack>
          {primaryLender?.lender && (
            <Typography variant={'h6'} color={'text.secondary'}>
              {primaryLender.lender.name}
            </Typography>
          )}

          <Typography variant={'h5'}>Primary Lender Recommendation</Typography>
          <Typography>Please provide the rationale for why this is the primary recommendation.</Typography>
        </Stack>

        {!primaryLender?.lender && (
          <Alert severity="error">
            <AlertTitle sx={{ fontSize: 16 }} color={'inherit'}>
              No primary lender set.
            </AlertTitle>

            <Typography variant="body2">
              Please set a lender from either a loan calculator or lender comparison quote.
            </Typography>
          </Alert>
        )}

        <LayoutGrid columnSpacing={3} rowSpacing={2} breakPoints={{ xs: 12, sm: 6 }}>
          <FieldWrapper
            fieldId={'cost'}
            label={'Cost'}
            error={!!errors?.cost}
            errorMessage={errors?.cost?.message}
            renderField={(error, id) => (
              <TextField
                id={id}
                disabled={bidSent}
                rows={4}
                multiline
                {...register('cost')}
                error={error}
                slotProps={{
                  htmlInput: {
                    maxLength: -1,
                  },
                }}
              />
            )}
          />

          <FieldWrapper
            fieldId={'customerStatedPriorities'}
            label={'Customer Stated Priorities'}
            error={!!errors?.customerStatedPriorities}
            errorMessage={errors?.customerStatedPriorities?.message}
            renderField={(error, id) => (
              <TextField
                id={id}
                rows={4}
                disabled={bidSent}
                multiline
                {...register('customerStatedPriorities')}
                error={error}
                slotProps={{
                  htmlInput: {
                    maxLength: -1,
                  },
                }}
              />
            )}
          />

          <FieldWrapper
            fieldId={'customerStatedNeedsAndObjectives'}
            label={'Customer Stated Needs And Objectives'}
            error={!!errors?.customerStatedNeedsAndObjectives}
            errorMessage={errors?.customerStatedNeedsAndObjectives?.message}
            renderField={(error, id) => (
              <TextField
                id={id}
                rows={4}
                disabled={bidSent}
                multiline
                {...register('customerStatedNeedsAndObjectives')}
                error={error}
                slotProps={{
                  htmlInput: {
                    maxLength: -1,
                  },
                }}
              />
            )}
          />

          <FieldWrapper
            fieldId={'customerPersonalCircumstances'}
            label={'Customer Personal Circumstances'}
            error={!!errors?.customerPersonalCircumstances}
            errorMessage={errors?.customerPersonalCircumstances?.message}
            renderField={(error, id) => (
              <TextField
                id={id}
                rows={4}
                disabled={bidSent}
                multiline
                {...register('customerPersonalCircumstances')}
                error={error}
                slotProps={{
                  htmlInput: {
                    maxLength: -1,
                  },
                }}
              />
            )}
          />

          <FieldWrapper
            fieldId={'otherRationaleOrComments'}
            label={'Other Rational or Comments'}
            error={!!errors?.otherRationaleOrComments}
            errorMessage={errors?.otherRationaleOrComments?.message}
            renderField={(error, id) => (
              <TextField
                id={id}
                rows={4}
                disabled={bidSent}
                multiline
                {...register('otherRationaleOrComments')}
                error={error}
                slotProps={{
                  htmlInput: {
                    maxLength: -1,
                  },
                }}
              />
            )}
          />

          <LayoutGridItem breakPoints={{ xs: 12 }}>
            <Stack direction={'row'} alignItems={'center'} justifyContent={'space-between'}>
              <Typography>
                Does the client fit the
                <Link
                  href={TargetMarketDeterminationLink}
                  target={'_blank'}
                  rel={'noreferrer'}
                  underline={'none'}
                  color={'inherit'}
                >
                  <strong> Target Market Determination </strong>
                </Link>
                for the product?
              </Typography>

              <Stack width={260}>
                <FieldWrapper
                  fieldId="meetsTargetMarketDetermination"
                  error={!!errors?.meetsTargetMarketDetermination}
                  errorMessage={errors?.meetsTargetMarketDetermination?.message}
                  renderField={(_, id) => (
                    <ToggleButtonField
                      clearable
                      control={control}
                      name={'meetsTargetMarketDetermination'}
                      id={id}
                      disabled={bidSent}
                    >
                      <ToggleButton value={true}>Yes</ToggleButton>
                      <ToggleButton value={false}>No</ToggleButton>
                    </ToggleButtonField>
                  )}
                />
              </Stack>
            </Stack>
          </LayoutGridItem>

          {meetsTargetMarketDetermination === false && (
            <LayoutGridItem breakPoints={{ xs: 12 }}>
              <FieldWrapper
                fieldId={'whyCustomerDoesNotMeetTargetMarket'}
                label={'Please outline how the customer does not meet the Target Market?'}
                error={!!errors?.whyCustomerDoesNotMeetTargetMarket}
                errorMessage={errors?.whyCustomerDoesNotMeetTargetMarket?.message}
                renderField={(error, id) => (
                  <TextField
                    id={id}
                    rows={4}
                    multiline
                    disabled={bidSent}
                    {...register('whyCustomerDoesNotMeetTargetMarket', { shouldUnregister: true })}
                    error={error}
                  />
                )}
              />
            </LayoutGridItem>
          )}

          <LayoutGridItem breakPoints={{ xs: 12 }}>
            <Stack direction={'row'} spacing={1}>
              <InfoOutlined fontSize={'small'} />

              <Typography variant={'small'}>
                <b>Please note:</b> Under broker Design and Distribution Obligations (RG 274) please ensure that you
                carefully consider your client and the product target market when answering this question. If you
                indicate that the client does not meet the target marker, we will provide this reporting directly to the
                lender in line with our distributor obligations under RG 274.
              </Typography>
            </Stack>
          </LayoutGridItem>

          <LayoutGridItem breakPoints={{ xs: 12 }}>
            <Stack direction={'row'} alignItems={'center'} justifyContent={'space-between'}>
              <Typography>
                Does any party to this application expect any changes to their financial circumstances in the
                foreseeable future that may affect their ability to repay this loan?
              </Typography>

              <Stack width={260}>
                <FieldWrapper
                  fieldId="hasChangingCircumstances"
                  error={!!errors?.hasChangingCircumstances}
                  errorMessage={errors?.hasChangingCircumstances?.message}
                  renderField={(_, id) => (
                    <ToggleButtonField
                      clearable
                      control={control}
                      name={'hasChangingCircumstances'}
                      id={id}
                      disabled={bidSent}
                    >
                      <ToggleButton value={true}>Yes</ToggleButton>
                      <ToggleButton value={false}>No</ToggleButton>
                    </ToggleButtonField>
                  )}
                />
              </Stack>
            </Stack>
          </LayoutGridItem>

          {hasChangingCircumstances === true && (
            <LayoutGridItem breakPoints={{ xs: 12 }}>
              <FieldWrapper
                fieldId={'changingCircumstancesDetails'}
                label={'Please outline how the financial circumstances might change.'}
                error={!!errors?.changingCircumstancesDetails}
                errorMessage={errors?.changingCircumstancesDetails?.message}
                renderField={(error, id) => (
                  <TextField
                    id={id}
                    rows={4}
                    multiline
                    disabled={bidSent}
                    {...register('changingCircumstancesDetails', { shouldUnregister: true })}
                    error={error}
                  />
                )}
              />
            </LayoutGridItem>
          )}

          <Typography variant={'h5'}>Referral Fees</Typography>

          <LayoutGridItem breakPoints={{ xs: 12 }}>
            <Box>
              <Grid container spacing={2} alignItems={'center'} justifyContent={'space-between'}>
                <Grid item xs={8}>
                  <Typography>Will you be paying a referral partner for this deal?</Typography>
                </Grid>
                <Grid item xs={4}>
                  <FieldWrapper
                    fieldId={'payingReferralFees'}
                    error={!!errors.payingReferralFees}
                    errorMessage={errors.payingReferralFees?.message}
                    renderField={(_, id) => (
                      <ToggleButtonField id={id} name={'payingReferralFees'} control={control}>
                        <ToggleButton value={true}>Yes</ToggleButton>
                        <ToggleButton value={false}>No</ToggleButton>
                      </ToggleButtonField>
                    )}
                  />
                </Grid>
              </Grid>
            </Box>
          </LayoutGridItem>

          {payingReferralFees && (
            <LayoutGridItem breakPoints={{ xs: 12 }}>
              <FieldWrapper
                fieldId={'referralPartnerName'}
                label={'Referral Partner Name'}
                error={!!errors.referralPartnerName}
                errorMessage={errors.referralPartnerName?.message}
                renderField={(error) => <TextField {...register(`referralPartnerName`)} error={error} />}
              />
            </LayoutGridItem>
          )}

          {payingReferralFees && (
            <FieldWrapper
              fieldId={'referralFeeMethod'}
              label={'Referral Fee Method'}
              error={!!errors.referralFeeMethod}
              errorMessage={errors.referralFeeMethod?.message}
              renderField={(_, id) => (
                <ToggleButtonField id={id} name={'referralFeeMethod'} control={control}>
                  <ToggleButton value={EnumsReferralHubsReferralHubFeeType.FlatFee}>$</ToggleButton>
                  <ToggleButton value={EnumsReferralHubsReferralHubFeeType.Percentage}>%</ToggleButton>
                </ToggleButtonField>
              )}
            />
          )}

          {payingReferralFees && (
            <FieldWrapper
              fieldId={'referralFeeEstimate'}
              label={'Estimated Amount'}
              error={!!errors.referralFeeEstimate}
              errorMessage={errors.referralFeeEstimate?.message}
              renderField={(error, id) =>
                referralFeeMethod === EnumsReferralHubsReferralHubFeeType.FlatFee ? (
                  <CurrencyField
                    id={id}
                    control={control}
                    name={'referralFeeEstimate'}
                    error={error}
                    decimalScale={2}
                    placeholder={'0.00'}
                  />
                ) : (
                  <PercentageField id={id} control={control} name={'referralFeeEstimate'} error={error} />
                )
              }
            />
          )}
        </LayoutGrid>
      </Stack>

      <Stack spacing={1}>
        <Stack>
          {secondaryLender?.lender && (
            <Typography variant={'h6'} color={'text.secondary'}>
              {secondaryLender?.lender?.name}
            </Typography>
          )}

          <Typography variant={'h5'}>Secondary Lender Recommendation</Typography>
          <Typography>Please provide the rationale for why this is the secondary recommendation.</Typography>
        </Stack>

        {!secondaryLender?.lender && (
          <Alert severity="error">
            <AlertTitle sx={{ fontSize: 16 }} color={'inherit'}>
              No secondary lender set.
            </AlertTitle>

            <Typography variant="body2">
              Please set a lender from either a loan calculator or lender comparison quote.
            </Typography>
          </Alert>
        )}

        <LayoutGrid breakPoints={{ xs: 12, sm: 6 }}>
          <FieldWrapper
            fieldId={'secondaryLenderReason'}
            label={'Why this is the secondary option.'}
            error={!!errors?.secondaryLenderReason}
            errorMessage={errors?.secondaryLenderReason?.message}
            renderField={(error, id) => (
              <TextField
                id={id}
                rows={4}
                multiline
                disabled={bidSent}
                {...register('secondaryLenderReason')}
                error={error}
                slotProps={{
                  htmlInput: {
                    maxLength: -1,
                  },
                }}
              />
            )}
          />
        </LayoutGrid>
      </Stack>
    </Stack>
  );
};
