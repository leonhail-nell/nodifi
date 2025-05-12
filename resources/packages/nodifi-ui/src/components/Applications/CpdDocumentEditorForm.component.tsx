import InfoOutlined from '@mui/icons-material/InfoOutlined';
import { Alert, AlertTitle, Divider, Link, Stack, TextField, ToggleButton, Typography } from '@mui/material';
import { EnumsReferralHubsReferralHubFeeType } from '@nodifi/types';
import { useFormContext, useWatch } from 'react-hook-form';
import { TargetMarketDeterminationLink } from '../../constants';
import { EditCpdDocumentSchemaType } from '../../schemas';
import { LayoutGrid } from '../common/LayoutGrid/LayoutGrid';
import { LayoutGridItem } from '../common/LayoutGrid/LayoutGridItem';
import { CurrencyField } from '../Forms/CurrencyField.component';
import { FieldWrapper } from '../Forms/FieldWrapper/FieldWrapper.component';
import { PercentageField } from '../Forms/PercentageField.component';
import { ToggleButtonField } from '../Forms/ToggleButtonField.component';

type CpddDocumentEditorFormProps = {
  primaryLender?: App.Enablement.Data.Responses.LenderDetailsData;
};

export const CpdDocumentEditorForm = ({ primaryLender }: CpddDocumentEditorFormProps) => {
  const {
    control,
    register,
    formState: { errors },
  } = useFormContext<EditCpdDocumentSchemaType>();

  const [meetsTargetMarketDetermination, hasChangingCircumstances, payingReferralFees, referralFeeMethod] = useWatch({
    control,
    name: ['meetsTargetMarketDetermination', 'hasChangingCircumstances', 'payingReferralFees', 'referralFeeMethod'],
  });

  return (
    <Stack spacing={2}>
      {!primaryLender?.lender && (
        <Alert severity="error">
          <AlertTitle sx={{ fontSize: 16 }} color={'inherit'}>
            No primary lender set.
          </AlertTitle>
          <Typography variant="body2">
            Please set a lender from either the loan details, a loan calculator or lender comparison quote.
          </Typography>
        </Alert>
      )}

      <LayoutGrid breakPoints={{ xs: 12, sm: 6 }} rowSpacing={1} columnSpacing={2}>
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
          <LayoutGridItem breakPoints={{ xs: 12, sm: 6 }}>
            <FieldWrapper
              fieldId={'targetMarketOutline'}
              label="Please outline how the customer does not meet the Target Market?"
              error={!!errors.whyCustomerDoesNotMeetTargetMarket}
              errorMessage={errors.whyCustomerDoesNotMeetTargetMarket?.message}
              renderField={(error) => (
                <TextField
                  multiline
                  rows={3}
                  {...register(`whyCustomerDoesNotMeetTargetMarket`)}
                  error={error}
                  slotProps={{
                    htmlInput: {
                      maxLength: -1,
                    },
                  }}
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
              carefully consider your client and the product target market when answering this question. If you indicate
              that the client does not meet the target marker, we will provide this reporting directly to the lender in
              line with our distributor obligations under RG 274.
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
          <LayoutGridItem breakPoints={{ xs: 12, sm: 6 }}>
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
                  {...register('changingCircumstancesDetails', { shouldUnregister: true })}
                  error={error}
                  slotProps={{
                    htmlInput: {
                      maxLength: -1,
                    },
                  }}
                />
              )}
            />
          </LayoutGridItem>
        )}

        <LayoutGridItem breakPoints={{ xs: 12 }}></LayoutGridItem>
      </LayoutGrid>

      <Divider />

      <LayoutGrid breakPoints={{ xs: 6 }} rowSpacing={1} columnSpacing={2}>
        <Typography variant={'h3'}>Referral Fees</Typography>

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
  );
};
