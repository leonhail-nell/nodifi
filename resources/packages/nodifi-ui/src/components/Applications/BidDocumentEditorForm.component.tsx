import InfoOutlined from '@mui/icons-material/InfoOutlined';
import { Divider, Link, Stack, TextField, ToggleButton, Typography } from '@mui/material';
import { EnumsReferralHubsReferralHubFeeType } from '@nodifi/types';
import { useFormContext } from 'react-hook-form';
import { Modal, TargetMarketDeterminationLink } from '../../constants';
import { useModal } from '../../hooks';
import { BidDocumentEditorFormSchemaType } from '../../schemas';
import { LayoutGrid } from '../common/LayoutGrid/LayoutGrid';
import { LayoutGridItem } from '../common/LayoutGrid/LayoutGridItem';
import { CurrencyField } from '../Forms/CurrencyField.component';
import { FieldWrapper } from '../Forms/FieldWrapper/FieldWrapper.component';
import { PercentageField } from '../Forms/PercentageField.component';
import { ToggleButtonField } from '../Forms/ToggleButtonField.component';
import { EditBidSecondaryLenderDrawer } from './EditBidSecondaryLenderDrawer.component';
import { EditLoanDetailsDrawer } from './EditLoanDetailsDrawer/EditLoanDetailsDrawer.component';
import { LoanSummaryPanel } from './LoanSummaryPanel.component';
import { SecondaryLenderSummaryCard } from './SecondaryLenderSummaryCard.component';

type BidDocumentEditorFormProps = {
  primaryLender?: App.Enablement.Data.Responses.LenderDetailsData;
  secondaryLender?: App.Enablement.Data.Responses.BidSecondaryLenderData;
  bidSent?: boolean;
  isSecured?: boolean;
};

export const BidDocumentEditorForm = ({
  primaryLender,
  secondaryLender,
  bidSent,
  isSecured,
}: BidDocumentEditorFormProps) => {
  const {
    register,
    control,
    watch,
    formState: { errors },
  } = useFormContext<BidDocumentEditorFormSchemaType>();

  const [openLoanDetailsDrawer] = useModal(Modal.EditLoanDetailsDrawer);
  const [openSecondaryLenderDrawer] = useModal(Modal.EditBidSecondaryLenderDrawer);

  const [meetsTargetMarketDetermination, hasChangingCircumstances, payingReferralFees, referralFeeMethod] = watch([
    'meetsTargetMarketDetermination',
    'hasChangingCircumstances',
    'payingReferralFees',
    'referralFeeMethod',
  ]);

  return (
    <Stack spacing={3}>
      <Stack spacing={2}>
        <Typography variant={'h3'}>Lender Recommendation</Typography>
        <LoanSummaryPanel
          lenderDetails={primaryLender}
          isSecured={isSecured}
          onEdit={openLoanDetailsDrawer}
          bidSent={bidSent}
        />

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
            <LayoutGrid spacing={2} alignItems={'center'} justifyContent={'space-between'}>
              <LayoutGridItem breakPoints={{ xs: 12, sm: 6, md: 9 }}>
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
              </LayoutGridItem>
              <LayoutGridItem breakPoints={{ xs: 12, sm: 6, md: 3 }}>
                <FieldWrapper
                  fieldId="meetsTargetMarketDetermination"
                  error={!!errors.meetsTargetMarketDetermination}
                  errorMessage={errors.meetsTargetMarketDetermination?.message}
                  renderField={(_, id) => (
                    <ToggleButtonField id={id} name={'meetsTargetMarketDetermination'} control={control}>
                      <ToggleButton value={true}>Yes</ToggleButton>
                      <ToggleButton value={false}>No</ToggleButton>
                    </ToggleButtonField>
                  )}
                />
              </LayoutGridItem>
            </LayoutGrid>
          </LayoutGridItem>

          {meetsTargetMarketDetermination === false && (
            <LayoutGridItem breakPoints={{ xs: 12, md: 6 }}>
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
            <LayoutGrid spacing={2} alignItems={'center'} justifyContent={'space-between'}>
              <LayoutGridItem breakPoints={{ xs: 12, sm: 6, md: 9 }}>
                <Typography width={'80%'}>
                  Does any party to this application expect any changes to their financial circumstances in the
                  foreseeable future that may affect their ability to repay this loan?
                </Typography>
              </LayoutGridItem>
              <LayoutGridItem breakPoints={{ xs: 12, sm: 6, md: 3 }}>
                <FieldWrapper
                  fieldId="hasChangingCircumstances"
                  error={!!errors?.hasChangingCircumstances}
                  errorMessage={errors?.hasChangingCircumstances?.message}
                  renderField={(_, id) => (
                    <ToggleButtonField clearable control={control} name={'hasChangingCircumstances'} id={id}>
                      <ToggleButton value={true}>Yes</ToggleButton>
                      <ToggleButton value={false}>No</ToggleButton>
                    </ToggleButtonField>
                  )}
                />
              </LayoutGridItem>
            </LayoutGrid>
          </LayoutGridItem>

          {hasChangingCircumstances === true && (
            <LayoutGridItem breakPoints={{ xs: 12, md: 6 }}>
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
        </LayoutGrid>
      </Stack>

      <Divider />

      <Stack spacing={2}>
        <Typography variant={'h3'}>Alternative Lender</Typography>
        <SecondaryLenderSummaryCard
          lenderDetails={secondaryLender}
          onEdit={openSecondaryLenderDrawer}
          isSecured={isSecured}
          bidSent={bidSent}
        />

        <LayoutGrid breakPoints={{ xs: 12, sm: 6 }}>
          <FieldWrapper
            fieldId={'secondaryLenderReason'}
            label={'Why this is the alternative option.'}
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

        <Divider />

        <Typography variant={'h5'}>Referral Fees</Typography>

        <LayoutGrid spacing={3} breakPoints={{ xs: 6 }}>
          <LayoutGridItem breakPoints={{ xs: 12 }}>
            <LayoutGrid spacing={2} alignItems={'center'} justifyContent={'space-between'}>
              <LayoutGridItem breakPoints={{ xs: 12, sm: 6, md: 9 }}>
                <Typography>Will you be paying a referral partner for this deal?</Typography>
              </LayoutGridItem>
              <LayoutGridItem breakPoints={{ xs: 12, sm: 6, md: 3 }}>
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
              </LayoutGridItem>
            </LayoutGrid>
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

      <EditLoanDetailsDrawer />
      <EditBidSecondaryLenderDrawer />
    </Stack>
  );
};
