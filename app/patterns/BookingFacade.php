<?php
// PATTERN: Structural - Facade.
// Booking touches several parts (service lookup, slot check, builder, database transaction, events).
// This class gives controllers and the REST API one simple call: BookingFacade::book(...).
final class BookingFacade {
    /** @return array{ok:bool, id?:int, error?:string} */
    public static function book(int $userId, int $clinicId, int $serviceId, string $date, string $time): array {
        $svc = Service::find($serviceId, $clinicId);
        if (!$svc) return ['ok' => false, 'error' => 'That service does not exist at this clinic.'];
        if (!in_array($time, Appointment::availableSlots($clinicId, $serviceId, $date), true)) {
            return ['ok' => false, 'error' => 'That time is no longer available. Pick another time.'];
        }
        $data = (new AppointmentBuilder())->forUser($userId)->atClinic($clinicId)->forService($svc)->on($date, $time)->withFee((float)RESERVATION_FEE)->build();
        $id = Appointment::create($data);
        if (!$id) return ['ok' => false, 'error' => 'That time was just taken. Pick another time.'];
        EventDispatcher::dispatch('appointment.booked', ['user_id' => $userId, 'appointment' => $id, 'clinic' => $clinicId, 'when' => "$date $time"]);
        return ['ok' => true, 'id' => $id];
    }
}
