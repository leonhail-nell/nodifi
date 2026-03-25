import CallSplitOutlined from '@mui/icons-material/CallSplitOutlined';
import EmailOutlined from '@mui/icons-material/EmailOutlined';
import OpenInNewOutlined from '@mui/icons-material/OpenInNewOutlined';
import PhoneOutlined from '@mui/icons-material/PhoneOutlined';
import PlaceOutlined from '@mui/icons-material/PlaceOutlined';
import { Box, Button, IconButton, Stack, SvgIcon, Typography } from '@mui/material';
import { t } from '@nodifi/i18n';
import { individuals } from '@nodifi/paths/shared/individuals.paths';
import { organisations } from '@nodifi/paths/shared/organisations.paths';
import { EnumsApplicationsIntroducerType, TypeOfEnumsApplicationsIntroducerType } from '@nodifi/types';
import { formatCurrency, formatPhoneWithPattern } from '@nodifi/utils';
import { memo, useCallback, useMemo } from 'react';
import { Modal } from '../../../constants';
import { useModal } from '../../../hooks';
import { SetIntroducerDrawer } from './SetIntroducerDrawer.component';

const DetailRow = memo(
  ({
    icon: Icon,
    label,
    value,
    href,
  }: {
    icon: typeof SvgIcon;
    label: string;
    value: string | null;
    href?: string;
  }) => {
    if (!value) return null;

    const content = (
      <Stack direction={'column'} sx={{ flex: 1 }}>
        <Typography variant={'small'} color={'text.secondary'} lineHeight={1.2}>
          {label}
        </Typography>
        <Typography
          component={href ? 'a' : 'span'}
          href={href}
          color={'text.primary'}
          lineHeight={1.2}
          sx={{
            textDecoration: 'none',
          }}
        >
          {value}
        </Typography>
      </Stack>
    );

    return (
      <Stack direction={'row'} spacing={1} display={'flex'} alignItems={'flex-start'} alignSelf={'stretch'}>
        <Box
          sx={{
            display: 'flex',
            alignItems: 'flex-start',
            justifyContent: 'center',
            width: 32,
            height: 32,
            bgcolor: 'blueGrey.50',
            padding: 1,
            borderRadius: 2,
            flexShrink: 0,
          }}
        >
          <Icon sx={{ fontSize: 16, color: 'text.primary' }} />
        </Box>
        {content}
      </Stack>
    );
  }
);

const NameRow = memo(
  ({
    type,
    name,
    onClick,
    showCrmLink,
  }: {
    type: TypeOfEnumsApplicationsIntroducerType;
    name: string;
    onClick: () => void;
    showCrmLink: boolean;
  }) => {
    return (
      <Stack direction={'row'} alignItems={'center'} justifyContent={'space-between'}>
        <Stack direction={'column'} sx={{ flex: 1 }}>
          <Typography variant={'small'} color={'text.secondary'}>
            {t(`introducerType.${type}`, { ns: 'applications' })}
          </Typography>
          <Typography variant={'body2'}>{name}</Typography>
        </Stack>
        {showCrmLink && (
          <IconButton onClick={onClick} aria-label={`Open ${name} in new tab`}>
            <OpenInNewOutlined sx={{ fontSize: 20 }} color={'info'} />
          </IconButton>
        )}
      </Stack>
    );
  }
);

interface IntroducerItemProps {
  introducer: App.Data.Applications.IntroducerData;
}

const IntroducerItem = memo(({ introducer }: IntroducerItemProps) => {
  const handleClick = useCallback(() => {
    if (!introducer.crmId) {
      return null;
    }

    window.open(
      introducer.type === EnumsApplicationsIntroducerType.Organisation
        ? organisations.organisations.organisation.href(introducer.crmId)
        : individuals.individuals.individual.href(introducer.crmId),
      '_blank'
    );
  }, [introducer]);

  return (
    <Stack spacing={1}>
      <NameRow type={introducer.type} name={introducer.name} onClick={handleClick} showCrmLink={!!introducer.crmId} />
      <DetailRow
        icon={PhoneOutlined}
        label={'Phone'}
        value={introducer.phone ? formatPhoneWithPattern(introducer.phone) : null}
        href={introducer.phone ? `tel:${introducer.phone}` : undefined}
      />
      <DetailRow
        icon={EmailOutlined}
        label={'Email'}
        value={introducer.email}
        href={introducer.email ? `mailto:${introducer.email}` : undefined}
      />
      {introducer.address && <DetailRow icon={PlaceOutlined} label={'Address'} value={introducer.address} />}
      {!!introducer.partnerSplit && (
        <DetailRow icon={CallSplitOutlined} label={'Partner Split'} value={formatCurrency(introducer.partnerSplit)} />
      )}
    </Stack>
  );
});

interface IntroducerContentProps {
  application?: string;
  introducerData?: App.Data.Applications.IntroducerDetailsData | null;
}

export const IntroducerContent = ({ application, introducerData }: IntroducerContentProps) => {
  const [openSetIntroducerDrawer] = useModal(Modal.SetIntroducerDrawer);

  const hasIntroducerDetails = useMemo(
    () => introducerData?.introducer || introducerData?.introducerSupport || introducerData?.organisation,
    [introducerData]
  );

  return (
    <Stack spacing={2}>
      <Stack spacing={1}>
        <Typography variant={'h6'}>Introducer Details</Typography>
        {hasIntroducerDetails ? (
          <Stack spacing={2}>
            {introducerData?.introducer && <IntroducerItem introducer={introducerData.introducer} />}
            {introducerData?.introducerSupport && <IntroducerItem introducer={introducerData.introducerSupport} />}
            {introducerData?.organisation && <IntroducerItem introducer={introducerData.organisation} />}
          </Stack>
        ) : (
          <Typography color={'text.secondary'}>No Introducer Set.</Typography>
        )}
      </Stack>

      <Box>
        <Button
          variant={'text'}
          color={'info'}
          disabled={introducerData?.isClosedWon || introducerData?.isFromAfx}
          onClick={openSetIntroducerDrawer}
        >
          Set Introducer
        </Button>
      </Box>
      <SetIntroducerDrawer application={application} introducerData={introducerData} />
    </Stack>
  );
};
