import { describe, expect, it } from 'vitest';
import { getBirthdayMessage } from '../../getBirthdayMessage';

describe('getBirthdayMessage', () => {
  const today = new Date();

  it('returns null if dateOfBirth is null', () => {
    expect(getBirthdayMessage('Alice', null)).toBeNull();
  });

  it('returns today message if birthday is today', () => {
    const dob = new Date();
    dob.setFullYear(dob.getFullYear() - 18);
    expect(getBirthdayMessage('Alice', dob.toISOString())).toBe(
      `Alice's 18<sup style="font-size: 10px; color: inherit">th</sup> birthday is today!`
    );
  });

  it('returns tomorrow message if birthday is tomorrow', () => {
    const tomorrow = new Date(today);
    tomorrow.setDate(today.getDate() + 1);
    const dob = new Date(tomorrow.getFullYear() - 30, tomorrow.getMonth(), tomorrow.getDate()).toISOString();

    const message = getBirthdayMessage('Bob', dob);
    expect(message).toContain('tomorrow');
    expect(message).toContain('on the');
  });

  it('returns message with days until birthday if within 30 days', () => {
    const in5Days = new Date(today);
    in5Days.setDate(today.getDate() + 5);
    const dob = new Date(in5Days.getFullYear() - 25, in5Days.getMonth(), in5Days.getDate()).toISOString();

    const message = getBirthdayMessage('Charlie', dob);
    expect(message).toContain('in 5 days');
    expect(message).toContain('on the');
  });

  it('returns null if birthday is more than 30 days away', () => {
    const in40Days = new Date(today);
    in40Days.setDate(today.getDate() + 40);
    const dob = new Date(in40Days.getFullYear() - 20, in40Days.getMonth(), in40Days.getDate()).toISOString();

    expect(getBirthdayMessage('Dave', dob)).toBeNull();
  });
});
