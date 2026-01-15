import CallSplitOutlined from '@mui/icons-material/CallSplitOutlined';
import EmailOutlined from '@mui/icons-material/EmailOutlined';
import OpenInNewOutlined from '@mui/icons-material/OpenInNewOutlined';
import PhoneOutlined from '@mui/icons-material/PhoneOutlined';
import PlaceOutlined from '@mui/icons-material/PlaceOutlined';
import { Box, IconButton, Stack, SvgIcon, Typography } from '@mui/material';
import { individuals } from '@nodifi/paths/shared/individuals.paths';
import { organisations } from '@nodifi/paths/shared/organisations.paths';
import { formatCurrency, formatPhoneWithPattern } from '@nodifi/utils';
import { memo, useCallback } from 'react';
import { useNavigate } from 'react-router-dom';
import { usePlatformContext } from '../../../providers';

interface IntroducerItemData {
  type: 'individual' | 'organisation';
  id: string;
  label: string;
  name: string;
  phone: string | null;
  email: string | null;
  address?: string | null;
  partnerSplit?: number | null;
}

// TODO: Mock data for development - to be replaced with API hook in NDPT-27441
const mockIntroducerData: IntroducerItemData[] = [
  {
    type: 'individual',
    id: '123',
    label: 'Introducer',
    name: 'Lorenzo Ultimo',
    phone: '0400123456',
    email: 'lorenzo@ultimo.accounting',
  },
  {
    type: 'organisation',
    id: '456',
    label: 'Organisation',
    name: 'Ultimo Accounting',
    phone: '0880008000',
    email: 'contact@ultimo.accounting',
    address: '151 Pirie Street Adelaide, South Australia 5000',
    partnerSplit: 99999999.99,
  },
];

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
      <Stack direction="column" sx={{ flex: 1 }}>
        <Typography variant="small" color="text.secondary">
          {label}
        </Typography>
        <Typography
          variant="body2"
          component={href ? 'a' : 'span'}
          href={href}
          sx={{
            textDecoration: 'none',
            color: 'text.primary',
            '&:hover': href ? { textDecoration: 'underline' } : undefined,
          }}
        >
          {value}
        </Typography>
      </Stack>
    );

    return (
      <Stack direction="row" spacing={1} alignItems="flex-start">
        <Box
          sx={{
            display: 'flex',
            alignItems: 'center',
            justifyContent: 'center',
            width: 32,
            height: 32,
            bgcolor: 'grey.200',
            borderRadius: 1,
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

const NameRow = memo(({ label, name, onClick }: { label: string; name: string; onClick: () => void }) => {
  return (
    <Stack direction="row" alignItems="center" justifyContent="space-between">
      <Stack direction="column" sx={{ flex: 1 }}>
        <Typography variant="small" color="text.secondary">
          {label}
        </Typography>
        <Typography variant="body2" fontWeight={600}>
          {name}
        </Typography>
      </Stack>
      <IconButton size="small" onClick={onClick} aria-label={`Open ${name} in new tab`} sx={{ color: 'info.main' }}>
        <OpenInNewOutlined sx={{ fontSize: 20 }} />
      </IconButton>
    </Stack>
  );
});

interface IntroducerItemProps {
  data: IntroducerItemData;
  showPartnerSplit?: boolean | null;
}

const IntroducerItem = memo(({ data, showPartnerSplit = false }: IntroducerItemProps) => {
  const navigate = useNavigate();

  const handleClick = useCallback(() => {
    switch (data.type) {
      case 'individual':
        navigate(individuals.individuals.individual.href(data.id));
        break;
      case 'organisation':
        navigate(organisations.organisations.organisation.href(data.id));
        break;
      default:
        break;
    }
  }, [data, navigate]);

  return (
    <Stack spacing={1}>
      <NameRow label={data.type} name={data.name} onClick={handleClick} />
      <DetailRow
        icon={PhoneOutlined}
        label="Phone"
        value={data.phone ? formatPhoneWithPattern(data.phone) : null}
        href={data.phone ? `tel:${data.phone}` : undefined}
      />
      <DetailRow
        icon={EmailOutlined}
        label="Email"
        value={data.email}
        href={data.email ? `mailto:${data.email}` : undefined}
      />
      <DetailRow icon={PlaceOutlined} label="Address" value={data.address || ''} />
      {showPartnerSplit && data.partnerSplit !== null && data.partnerSplit !== undefined && (
        <DetailRow icon={CallSplitOutlined} label="Partner Split" value={formatCurrency(data.partnerSplit)} />
      )}
    </Stack>
  );
});

export const IntroducerContent = () => {
  const { isAfx } = usePlatformContext();

  // TODO: Replace with useIntroducerDetails hook in NDPT-27441
  const data = mockIntroducerData;

  if (!data || data.length === 0) {
    return null;
  }

  return (
    <Stack spacing={2} sx={{ py: 0, pb: 2 }}>
      <Typography variant="h6">Introducer Details</Typography>

      {data.map((introducer) => (
        <IntroducerItem key={introducer.id} data={introducer} showPartnerSplit={isAfx} />
      ))}
    </Stack>
  );
};
