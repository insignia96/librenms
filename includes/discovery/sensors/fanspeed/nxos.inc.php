<?php
/*
 * nxos.inc.php
 *
 * LibreNMS NX-OS Fan speed (RPM)
 *
 * This program is free software: you can redistribute it and/or modify it
 * under the terms of the GNU General Public License as published by the
 * Free Software Foundation, either version 3 of the License, or (at your
 * option) any later version.  Please see LICENSE.txt at the top level of
 * the source code distribution for details.
 *
 * @link        https://www.librenms.org
 */

$fan_speeds = SnmpQuery::hideMib()->numeric()->walk('CISCO-ENTITY-FRU-CONTROL-MIB::cefcFanSpeed')->values();

if (is_array($fan_speeds)) {
    foreach ($fan_speeds as $oid => $speed) {
        // Extract entPhysicalIndex from OID
        $split_oid = explode('.', $oid);
        $index = $split_oid[count($split_oid) - 1];

        // Get fan name from ENTITY-MIB
        $descr = SnmpQuery::get('ENTITY-MIB::entPhysicalName.' . $index)->value();

        // Skip if no description or invalid speed
        if (empty($descr) || ! is_numeric($speed)) {
            continue;
        }

        // Full numeric OID for polling
        $sensor_oid = '.1.3.6.1.4.1.9.9.117.1.4.2.1.1.' . $index;

        discover_sensor(
            null,           // unused
            'fanspeed',     // class
            $device,        // device array
            $sensor_oid,    // OID
            $index,         // index
            'nxos',         // type
            $descr,         // description
            1,              // divisor (RPM is already in correct units)
            1,              // multiplier
            null,           // low_limit
            null,           // low_warn_limit
            null,           // warn_limit
            null,           // high_limit
            $speed          // current value
        );
    }
}
